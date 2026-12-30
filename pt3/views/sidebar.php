<div id="mySidebar" class="col-auto bg-dark text-white offcanvas-lg offcanvas-start">
  <div class="p-4 d-flex flex-column justify-content-between min-vh-100" style="width: 260px;">
    <div>
      <a href="<?php echo BASE_URL; ?>" class="navbar-brand text-white d-block mb-3">
        <h5 class="fw-bold mb-0 text-white">Flora Paper Hub</h5>
      </a>
      <hr class="text-secondary">

      <ul class="mynav nav nav-pills flex-column">
        <li class="nav-item mb-2">
          <a href="<?php echo BASE_URL; ?>" class="nav-link text-white ps-2">
            <i class="bi bi-house-door me-2"></i>Home
          </a>
        </li>
        <li class="nav-item mb-2">
          <a href="<?php echo BASE_URL; ?>" class="nav-link text-white ps-2">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
          </a>
        </li>
        <li class="nav-item mb-2">
          <a href="<?php echo BASE_URL; ?>productcontroller" class="nav-link text-white ps-2">
            <i class="bi bi-box-seam me-2"></i>Products
          </a>
        </li>
        <li class="nav-item mb-2">
          <a href="<?php echo BASE_URL; ?>customercontroller" class="nav-link text-white ps-2">
            <i class="bi bi-people me-2"></i>Customers
          </a>
        </li>
        <li class="nav-item mb-2">
          <a href="<?php echo BASE_URL; ?>staffcontroller" class="nav-link text-white ps-2">
            <i class="bi bi-person-badge me-2"></i>Staffs
          </a>
        </li>
        <li class="nav-item mb-2">
          <a href="<?php echo BASE_URL; ?>ordercontroller" class="nav-link text-white ps-2">
            <i class="bi bi-cart3 me-2"></i>Orders
          </a>
        </li>
      </ul>
    </div>

    <div>
      <hr class="text-secondary">
      <div class="dropdown">
        <a href="#" class="text-decoration-none text-white dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
          <div class="rounded-circle bg-secondary text-center d-inline-block" style="width: 40px; height: 40px; line-height: 40px;">
            <i class="bi bi-person-fill text-white fs-5"></i>
          </div>
          <div class="ms-2 text-start">
            <h6 class="mb-0 text-nowrap small fw-bold">Abdul Safar</h6>
            <small class="text-white-50 text-nowrap d-block" style="font-size: 0.75rem;">A220329</small>
          </div>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow">
          <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>">Logout</a></li>
        </ul>
      </div>
    </div>
  </div>
</div>