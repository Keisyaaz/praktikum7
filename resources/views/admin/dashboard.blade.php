<h1>Admin Dashboard</h1>
@auth('admin')
<p>Welcome {{ auth('admin')->user()->name }}</p>
<form method="POST" action="{{ route('admin.logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>
@endauth
