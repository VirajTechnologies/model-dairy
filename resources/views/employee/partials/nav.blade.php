<nav class="bottom-nav">
  <a href="{{ route('employee.home') }}" class="nav-item {{ ($active ?? '') === 'home' ? 'active' : '' }}"><span class="nav-icon">🏠</span><span>Home</span></a>
  <a href="{{ route('employee.shops') }}" class="nav-item {{ ($active ?? '') === 'shops' ? 'active' : '' }}"><span class="nav-icon">🏪</span><span>Shops</span></a>
  <a href="{{ route('employee.collections') }}" class="nav-item {{ ($active ?? '') === 'collections' ? 'active' : '' }}"><span class="nav-icon">💰</span><span>Dues</span></a>
  <a href="{{ route('employee.history') }}" class="nav-item {{ ($active ?? '') === 'history' ? 'active' : '' }}"><span class="nav-icon">🧾</span><span>Orders</span></a>
  <form method="POST" action="{{ route('employee.logout') }}" style="display:contents;">
    @csrf
    <button type="submit" class="nav-item" style="background:none; border:none; padding:0; cursor:pointer; font-family:inherit;">
      <span class="nav-icon">🚪</span>
      <span>Logout</span>
    </button>
  </form>
</nav>
