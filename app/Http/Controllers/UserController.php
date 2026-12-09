<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    use ActivityLogger;

    public function __construct()
    {
        $this->middleware(['auth', 'active', 'permission:manage users']);
    }

    public function index(Request $request)
    {
        $query = User::with('roles');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%")
                  ->orWhere('phone', 'like', "%$s%");
            });
        }

        if ($request->filled('role')) {
            $role = $request->role;
            $query->whereHas('roles', function ($q) use ($role) {
                $q->where('name', $role);
            });
        }
        if ($request->filled('is_active')) $query->where('is_active', $request->is_active);

        $users = $query->orderByDesc('created_at')->paginate(20)->appends($request->all());
        $roles = Role::orderBy('name')->get();

        return view('users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|unique:users,email',
            'password'          => 'required|string|min:8|confirmed',
            'role'              => 'required|exists:roles,name',
            'phone'             => 'nullable|string|max:20',
            'daily_lead_target'   => 'nullable|integer|min:0|max:999',
            'monthly_lead_target' => 'nullable|integer|min:0|max:9999',
        ]);

        $user = User::create([
            'name'                => $request->name,
            'email'               => $request->email,
            'password'            => Hash::make($request->password),
            'phone'               => $request->phone,
            'is_active'           => $request->boolean('is_active', true),
            'daily_lead_target'   => (int) $request->input('daily_lead_target', 0),
            'monthly_lead_target' => (int) $request->input('monthly_lead_target', 0),
        ]);

        $user->assignRole($request->role);
        $this->logActivity('create', User::class, $user->id, 'User created: ' . $user->name);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->get();
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|unique:users,email,' . $user->id,
            'password'          => 'nullable|string|min:8|confirmed',
            'role'              => 'required|exists:roles,name',
            'phone'             => 'nullable|string|max:20',
            'daily_lead_target'   => 'nullable|integer|min:0|max:999',
            'monthly_lead_target' => 'nullable|integer|min:0|max:9999',
        ]);

        $data = [
            'name'                => $request->name,
            'email'               => $request->email,
            'phone'               => $request->phone,
            'is_active'           => $request->boolean('is_active'),
            'daily_lead_target'   => (int) $request->input('daily_lead_target', 0),
            'monthly_lead_target' => (int) $request->input('monthly_lead_target', 0),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        $user->syncRoles([$request->role]);

        $this->logActivity('update', User::class, $user->id, 'User updated: ' . $user->name);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();
        $this->logActivity('delete', User::class, $user->id, 'User deleted: ' . $user->name);

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }

    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "User $status successfully.");
    }

    public function dbBackupForm()
    {
        if (!Auth::user()->hasRole('Super Admin')) {
            abort(403);
        }
        return view('admin.db-backup');
    }

    public function dbBackup(Request $request)
    {
        if (!Auth::user()->hasRole('Super Admin')) {
            abort(403);
        }

        if (!Hash::check($request->input('password'), Auth::user()->password)) {
            return back()->withErrors(['password' => 'Incorrect password. Please try again.']);
        }

        $dbName  = config('database.connections.mysql.database');
        $tables  = DB::select('SHOW TABLES');
        $tblKey  = 'Tables_in_' . $dbName;
        $filename = 'crm_backup_' . now()->format('Ymd_His') . '.sql';

        $headers = [
            'Content-Type'        => 'application/octet-stream',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        return response()->stream(function () use ($tables, $tblKey) {
            echo "-- CRM Database Backup\n";
            echo "-- Generated: " . now()->format('Y-m-d H:i:s') . "\n";
            echo "-- Host: " . config('database.connections.mysql.host') . "\n\n";
            echo "SET FOREIGN_KEY_CHECKS=0;\n";
            echo "SET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n\n";

            foreach ($tables as $tableObj) {
                $table = $tableObj->$tblKey;

                // CREATE TABLE
                $create = DB::select("SHOW CREATE TABLE `{$table}`");
                $createSql = $create[0]->{'Create Table'};
                echo "-- Table: `{$table}`\n";
                echo "DROP TABLE IF EXISTS `{$table}`;\n";
                echo $createSql . ";\n\n";

                // Data — chunked to avoid memory issues
                $count = DB::table($table)->count();
                if ($count > 0) {
                    $columns = DB::getSchemaBuilder()->getColumnListing($table);
                    $colList = implode('`, `', $columns);

                    DB::table($table)->orderByRaw('1')->chunk(200, function ($rows) use ($table, $colList) {
                        $values = [];
                        foreach ($rows as $row) {
                            $row = (array) $row;
                            $escaped = array_map(function ($val) {
                                if ($val === null) return 'NULL';
                                return "'" . str_replace(
                                    ["\\", "'", "\n", "\r", "\x1a"],
                                    ["\\\\", "\\'", "\\n", "\\r", "\\Z"],
                                    $val
                                ) . "'";
                            }, $row);
                            $values[] = '(' . implode(', ', $escaped) . ')';
                        }
                        echo "INSERT INTO `{$table}` (`{$colList}`) VALUES\n";
                        echo implode(",\n", $values) . ";\n";
                    });
                    echo "\n";
                }

                flush();
            }

            echo "SET FOREIGN_KEY_CHECKS=1;\n";
        }, 200, $headers);
    }
}
