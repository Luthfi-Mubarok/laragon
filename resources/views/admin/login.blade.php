<form method="POST" action="/admin/login">
    @csrf
    <h3>Login Admin</h3>

    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password">
    
    <button type="submit">Login</button>
</form>

@if(session('error'))
<p style="color:red">{{ session('error') }}</p>
@endif
