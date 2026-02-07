<h1>login</h1>

<form action="{{ route('login.store') }}" method="POST">
    @csrf
   
    <input type="text" name="email" placeholder="email">
    <input type="text" name="password" placeholder="password">
   
    <button type="submit">login</button>
</form>

<p><a href="{{ route('register') }}">register</a></p>