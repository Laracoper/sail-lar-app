<h1>registration</h1>

<form action="{{ route('register.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="name">
    <input type="text" name="email" placeholder="email">
    <input type="text" name="password" placeholder="password">
    <input type="text" name="password_confirmation" placeholder="password_confirmation">
    <button type="submit">register</button>
</form>

<p><a href="{{ route('login') }}">login</a></p>
