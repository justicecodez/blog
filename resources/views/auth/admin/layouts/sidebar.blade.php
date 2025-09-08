<div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 sidebar">
    <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white min-vh-100">
        <a href="{{ route('admin.dashboard') }}"
            class="d-flex align-items-center  pb-3 mb-md-0 me-md-auto text-decoration-none">
            <span id="postAdmin" class="fs-5 text-white d-none d-sm-inline">Admin Panel</span>
        </a>
        <hr class="w-100 border-white opacity-25">
        <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start w-100"
            id="menu">
            <li class="nav-item w-100">
                <a href="{{ route('admin.dashboard') }}" class="nav-link align-middle px-3 active">
                    <i class="fs-4 bi-house-door-fill"></i> <span class="ms-1 d-none d-sm-inline">Dashboard</span>
                </a>
            </li>
            <li class="nav-item w-100">
                <a href="{{ route('admin.get.post') }}" class="nav-link px-3 align-middle">
                    <i class="fs-4 bi-pencil-square"></i> <span class="ms-1 d-none d-sm-inline">Posts</span>
                </a>
            </li>
        </ul>
    </div>
</div>
