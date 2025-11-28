@extends('layouts.lte.main')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Retur</title>
    <style>

        .main {
            flex: 1;
            padding: 30px 50px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h2 {
            font-size: 26px;
            font-weight: bold;
            color: #0b3d91;
        }

        .form-box {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            max-width: 600px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #0b3d91;
            margin-bottom: 8px;
            font-size: 15px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 15px;
            transition: all 0.3s;
            background-color: #f9f9f9;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #0b3d91;
            background-color: white;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 30px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s;
            display: inline-block;
            border: none;
            cursor: pointer;
            font-size: 15px;
        }

        .btn-primary {
            background-color: #0b3d91;
            color: white;
        }

        .btn-primary:hover {
            background-color: #1454b8;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(11, 61, 145, 0.3);
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(108, 117, 125, 0.3);
        }

        .error {
            color: #d9534f;
            font-size: 13px;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main {
                padding: 20px;
            }

            .form-box {
                padding: 25px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <main class="main">
        <div class="topbar">
            <h2>User</h2>
        </div>

        <div class="table-box">
            <h3>Tambah User</h3>
            <form action="{{ route('superadmin.user.store') }}" method="POST">
                @csrf
                <div style="margin-bottom:20px;">
                    <label for="nama" style="display:block;margin-bottom:8px;">Nama User</label>
                    <input type="text" name="nama" id="nama" required style="width:100%;padding:10px;border-radius:6px;border:1px solid #ccc;">
                </div>
                <div style="margin-bottom:20px;">
                    <label for="username" style="display:block;margin-bottom:8px;">Username</label>
                    <input type="text" name="username" id="username" required style="width:100%;padding:10px;border-radius:6px;border:1px solid #ccc;">
                </div>
                <div style="margin-bottom:20px;">
                    <label for="password" style="display:block;margin-bottom:8px;">Password</label>
                    <input type="password" name="password" id="password" required style="width:100%;padding:10px;border-radius:6px;border:1px solid #ccc;">
                </div>
                <div style="margin-bottom:20px;">
                    <label for="idrole" style="display:block;margin-bottom:8px;">Role</label>
                    <select name="idrole" id="idrole" required style="width:100%;padding:10px;border-radius:6px;border:1px solid #ccc;">
                        @foreach ($roles as $role)
                            <option value="{{ $role->{'NOMOR ROLE'} }}">{{ $role->{'NAMA ROLE'} }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-actions">
                    <a href="{{ route('superadmin.vendor.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
@endsection