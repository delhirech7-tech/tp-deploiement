@extends('layouts.app')

@section('title', 'View User')
@section('page-title', 'User Details: ' . $user->name)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">User Information</h3>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">ID</dt>
                    <dd class="col-sm-8">{{ $user->id }}</dd>

                    <dt class="col-sm-4">Name</dt>
                    <dd class="col-sm-8">{{ $user->name }}</dd>

                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8">{{ $user->email }}</dd>

                    <dt class="col-sm-4">Role</dt>
                    <dd class="col-sm-8">
                        <span class="badge badge-{{ $user->role == 'admin' ? 'primary' : 'secondary' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </dd>

                    <dt class="col-sm-4">Created At</dt>
                    <dd class="col-sm-8">{{ $user->created_at->format('Y-m-d H:i:s') }}</dd>

                    <dt class="col-sm-4">Updated At</dt>
                    <dd class="col-sm-8">{{ $user->updated_at->format('Y-m-d H:i:s') }}</dd>
                </dl>
            </div>
            <div class="card-footer">
                <a href="{{ route('users.index') }}" class="btn btn-default">Back to Users</a>
                <a href="{{ route('users.edit', $user) }}" class="btn btn-warning float-right">Edit User</a>
            </div>
        </div>
    </div>
</div>
@endsection
