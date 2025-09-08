<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin User Management</title>
    <style>
        body {
            background-color: #eef2f5;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }

        #users {
            max-width: 1000px;
            margin: 40px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }

        #users h2 {
            text-align: center;
            color: #2c3e50;
            font-size: 28px;
            margin-bottom: 10px;
        }

        #users p {
            text-align: center;
            color: #7f8c8d;
            margin-bottom: 25px;
        }

        .success-message {
            color: #27ae60;
            background: #eafaf1;
            border: 1px solid #27ae60;
            padding: 12px;
            border-radius: 6px;
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fdfdfd;
        }

        th, td {
            padding: 14px 16px;
            border-bottom: 1px solid #e1e4e8;
            text-align: left;
        }

        th {
            background-color: #f3f6f9;
            color: #2c3e50;
        }

        tr:hover {
            background-color: #f9fbfd;
        }

        button {
            padding: 6px 14px;
            border: none;
            border-radius: 4px;
            color: white;
            background-color: #e74c3c;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <div id="users" class="content-section">
        <h2>Admin User Management</h2>
        {{-- <p>Add or remove admin accounts, roles, permissions.</p> --}}

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->fullname }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
