<h1>secret</h1>
<p>hello {{Auth::user()->name}}</p>
<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">exit</button>
</form>