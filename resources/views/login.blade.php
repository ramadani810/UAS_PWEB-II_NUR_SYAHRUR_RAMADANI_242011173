@extends('layouts.app')

@section('content')

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">

    <div class="card shadow-lg p-4" style="width:420px; border-radius:20px;">

        <h2 class="text-center mb-4">Admin Login</h2>

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    required>

            </div>

            <div class="mb-3">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required>

            </div>

            <button
                class="btn btn-warning w-100">

                Login

            </button>

        </form>

    </div>

</div>

@endsection