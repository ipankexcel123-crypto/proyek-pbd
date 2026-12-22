@extends('layouts.app')

@section('title', 'Edit User - Toko Handphone')

@section('content')
    <h2>Edit Data User</h2>
    <a href="{{ url('/user') }}">&larr; Kembali ke Daftar User</a>
    <br><br>

    <form action="{{ url('/user/update/' . $data->iduser) }}" method="POST">
        @csrf
        <table style="border-collapse: separate; border-spacing: 0 12px;">
            <tr>
                <td>Username</td>
                <td>: <input type="text" name="username" class="form-input" value="{{ $data->username }}" required></td>
            </tr>
            <tr>
                <td>Password</td>
                <td>: <input type="text" name="password" class="form-input" value="{{ $data->password }}" required></td>
            </tr>
            <tr>
                <td>Role</td>
                <td>:
                    <select name="idrole" class="form-input" required>
                        @foreach($roles as $r)
                            <option value="{{ $r->idrole }}" {{ ($r->idrole == $data->idrole) ? 'selected' : '' }}>
                                {{ $r->nama_role }}
                            </option>
                        @endforeach
                    </select>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><br><button type="submit" class="btn btn-blue" style="display: inline-block; width: auto; padding: 10px 24px;">Update User</button></td>
            </tr>
        </table>
    </form>
@endsection
