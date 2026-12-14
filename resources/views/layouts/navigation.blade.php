<nav>
    <a href="{{ route('dashboard') }}">Dashboard</a> |
    <a href="{{ route('peralatan.index') }}">Peralatan</a> |
    <a href="{{ route('peminjaman.index') }}">Peminjaman</a> |
    <span>{{ Auth::user()->name }} ({{ Auth::user()->peran }})</span> |
    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
        @csrf
        <button type="submit">Log Out</button>
    </form>
</nav>
<hr>
