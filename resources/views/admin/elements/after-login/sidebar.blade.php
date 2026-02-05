@php
$admin = Auth::guard('admin')->user();
@endphp
<div id="layoutSidenav">
  <div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
      <div class="sb-sidenav-menu">
        <div class="nav">
          <div class="sb-sidenav-menu-heading">Dashboard</div>
          <a class="nav-link @if(Route::currentRouteName()=='admin.dashboard') {{'active'}} @endif" href="{{ route('admin.dashboard') }}">
            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
            Dashboard
          </a>
          <div class="sb-sidenav-menu-heading">Manage Settings</div>
          <a class="nav-link @if(Route::currentRouteName()=='admin.settings') {{'active'}} @endif" href="{{ route('admin.settings') }}">
            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
            Settings
          </a>
          @if($admin && $admin->role === 'admin')
          <div class="sb-sidenav-menu-heading">Manage User</div>
          <a class="nav-link collapsed @if(Route::currentRouteName()=='admin.add-user' || Route::currentRouteName()=='admin.user' || Route::currentRouteName()=='admin.edit-user') {{'active'}} @endif" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutssubadmin" aria-expanded="false" aria-controls="collapseLayouts">
            <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
            User
            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
          </a>
          <div class="collapse @if(Route::currentRouteName()=='admin.add-user' || Route::currentRouteName()=='admin.user' || Route::currentRouteName()=='admin.edit-user') {{'show'}} @endif" id="collapseLayoutssubadmin" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
            <nav class="sb-sidenav-menu-nested nav">
              <a class="nav-link @if(Route::currentRouteName()=='admin.add-user') {{'active'}} @endif" href="{{ route('admin.add-user') }}">Add User </a>
              <a class="nav-link @if(Route::currentRouteName()=='admin.user') {{'active'}} @endif" href="{{ route('admin.user') }}">User List</a>
            </nav>
          </div>
          @endif
          {{--<div class="sb-sidenav-menu-heading">Manage Cahtegory</div>
          <a class="nav-link collapsed @if(Route::currentRouteName()=='admin.add-category' || Route::currentRouteName()=='admin.category' || Route::currentRouteName()=='admin.edit-category') {{'active'}} @endif" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
          <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
          Category
          <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
          </a>
          <div class="collapse @if(Route::currentRouteName()=='admin.add-category' || Route::currentRouteName()=='admin.category' || Route::currentRouteName()=='admin.edit-category') {{'show'}} @endif" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
            <nav class="sb-sidenav-menu-nested nav">
              <a class="nav-link @if(Route::currentRouteName()=='admin.add-category') {{'active'}} @endif" href="{{ route('admin.add-category') }}">Add Category</a>
              <a class="nav-link @if(Route::currentRouteName()=='admin.category' || Route::currentRouteName()=='admin.edit-category') {{'active'}} @endif" href="{{ url('admin/category') }}">View Category</a>
            </nav>
          </div>--}}

          <div class="sb-sidenav-menu-heading">Manage Medicine Category</div>
          <a class="nav-link collapsed @if(Route::currentRouteName()=='admin.add-medicine-category' || Route::currentRouteName()=='admin.medicine-category' || Route::currentRouteName()=='admin.edit-medicine-category') {{'active'}} @endif" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsMedicineCategory" aria-expanded="false" aria-controls="collapseLayouts">
            <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
            Medicine Category
            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
          </a>
          <div class="collapse @if(Route::currentRouteName()=='admin.add-medicine-category' || Route::currentRouteName()=='admin.medicine-category' || Route::currentRouteName()=='admin.edit-medicine-category') {{'show'}} @endif" id="collapseLayoutsMedicineCategory" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
            <nav class="sb-sidenav-menu-nested nav">
              <a class="nav-link @if(Route::currentRouteName()=='admin.add-medicine-category') {{'active'}} @endif" href="{{ route('admin.add-medicine-category') }}">Add Medicine Category</a>
              <a class="nav-link @if(Route::currentRouteName()=='admin.medicine-category' || Route::currentRouteName()=='admin.edit-medicine-category') {{'active'}} @endif" href="{{ url('admin/medicine-category') }}">View Medicine Category</a>
            </nav>
          </div>

          <div class="sb-sidenav-menu-heading">Manage Medicine</div>
          <a class="nav-link collapsed @if(Route::currentRouteName()=='admin.add-medicine' || Route::currentRouteName()=='admin.medicine' || Route::currentRouteName()=='admin.edit-medicine') {{'active'}} @endif" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsMedicines" aria-expanded="false" aria-controls="collapseLayouts">
            <div class="sb-nav-link-icon"><i class="fas fa-pills"></i></div>
            Medicine
            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
          </a>
          <div class="collapse @if(Route::currentRouteName()=='admin.add-medicine' || Route::currentRouteName()=='admin.medicine' || Route::currentRouteName()=='admin.edit-medicine') {{'show'}} @endif" id="collapseLayoutsMedicines" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
            <nav class="sb-sidenav-menu-nested nav">
              <a class="nav-link @if(Route::currentRouteName()=='admin.add-medicine') {{'active'}} @endif" href="{{ route('admin.add-medicine') }}">Add Medicine</a>
              <a class="nav-link @if(Route::currentRouteName()=='admin.medicine' || Route::currentRouteName()=='admin.edit-medicine') {{'active'}} @endif" href="{{ route('admin.medicine') }}">View Medicine</a>
            </nav>
          </div>

          <div class="sb-sidenav-menu-heading">Manage Questionnaire</div>
          <a class="nav-link collapsed @if(Route::currentRouteName()=='admin.add-questionnaire' || Route::currentRouteName()=='admin.questionnaire' || Route::currentRouteName()=='admin.edit-questionnaire') {{'active'}} @endif" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsQuestionnaire" aria-expanded="false" aria-controls="collapseLayouts">
            <div class="sb-nav-link-icon"><i class="fas fa-question-circle"></i></div>
            Questionnaire
            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
          </a>
          <div class="collapse @if(Route::currentRouteName()=='admin.add-questionnaire' || Route::currentRouteName()=='admin.questionnaire' || Route::currentRouteName()=='admin.edit-questionnaire') {{'show'}} @endif" id="collapseLayoutsQuestionnaire" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
            <nav class="sb-sidenav-menu-nested nav">
              <a class="nav-link @if(Route::currentRouteName()=='admin.add-questionnaire') {{'active'}} @endif" href="{{ route('admin.add-questionnaire') }}">Add Questionnaire</a>
              <a class="nav-link @if(Route::currentRouteName()=='admin.questionnaire' || Route::currentRouteName()=='admin.edit-questionnaire') {{'active'}} @endif" href="{{ route('admin.questionnaire') }}">View Questionnaire</a>
            </nav>
          </div>

          <div class="sb-sidenav-menu-heading">Manage Question</div>
          <a class="nav-link collapsed @if(Route::currentRouteName()=='admin.add-question' || Route::currentRouteName()=='admin.question' || Route::currentRouteName()=='admin.edit-question') {{'active'}} @endif" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsQuestion" aria-expanded="false" aria-controls="collapseLayouts">
            <div class="sb-nav-link-icon"><i class="fas fa-comments"></i></div>
            Question
            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
          </a>
          <div class="collapse @if(Route::currentRouteName()=='admin.add-question' || Route::currentRouteName()=='admin.question' || Route::currentRouteName()=='admin.edit-question') {{'show'}} @endif" id="collapseLayoutsQuestion" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
            <nav class="sb-sidenav-menu-nested nav">
              <a class="nav-link @if(Route::currentRouteName()=='admin.add-question') {{'active'}} @endif" href="{{ route('admin.add-question') }}">Add Question</a>
              <a class="nav-link @if(Route::currentRouteName()=='admin.question' || Route::currentRouteName()=='admin.edit-question') {{'active'}} @endif" href="{{ route('admin.question') }}">View Question</a>
            </nav>
          </div>

          <div class="sb-sidenav-menu-heading">Manage Answer</div>
          <a class="nav-link collapsed @if(Route::currentRouteName()=='admin.add-answer' || Route::currentRouteName()=='admin.answer' || Route::currentRouteName()=='admin.edit-answer') {{'active'}} @endif" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsAnswer" aria-expanded="false" aria-controls="collapseLayouts">
            <div class="sb-nav-link-icon"><i class="fas fa-check-circle"></i></div>
            Answer
            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
          </a>
          <div class="collapse @if(Route::currentRouteName()=='admin.add-answer' || Route::currentRouteName()=='admin.answer' || Route::currentRouteName()=='admin.edit-answer') {{'show'}} @endif" id="collapseLayoutsAnswer" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
            <nav class="sb-sidenav-menu-nested nav">
              <a class="nav-link @if(Route::currentRouteName()=='admin.add-answer') {{'active'}} @endif" href="{{ route('admin.add-answer') }}">Add Answer</a>
              <a class="nav-link @if(Route::currentRouteName()=='admin.answer' || Route::currentRouteName()=='admin.edit-answer') {{'active'}} @endif" href="{{ route('admin.answer') }}">View Answer</a>
            </nav>
          </div>
          {{--
          <div class="sb-sidenav-menu-heading">Manage Product</div>
          <a class="nav-link collapsed @if(Route::currentRouteName()=='admin.add-product' || Route::currentRouteName()=='admin.product' || Route::currentRouteName()=='admin.edit-product') {{'active'}} @endif" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsProduct" aria-expanded="false" aria-controls="collapseLayouts">
            <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
            Product
            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
          </a>
          <div class="collapse @if(Route::currentRouteName()=='admin.add-product' || Route::currentRouteName()=='admin.product' || Route::currentRouteName()=='admin.edit-product') {{'show'}} @endif" id="collapseLayoutsProduct" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
            <nav class="sb-sidenav-menu-nested nav">
              <a class="nav-link @if(Route::currentRouteName()=='admin.add-product') {{'active'}} @endif" href="{{ route('admin.add-product') }}">Add Product</a>
              <a class="nav-link @if(Route::currentRouteName()=='admin.product' || Route::currentRouteName()=='admin.edit-product') {{'active'}} @endif" href="{{ url('admin/product') }}">View Product</a>
            </nav>
          </div>
          
          <div class="sb-sidenav-menu-heading">Manage CMS</div>
          <a class="nav-link collapsed @if(Route::currentRouteName()=='admin.add-cms' || Route::currentRouteName()=='admin.cmslist' || Route::currentRouteName()=='admin.edit-cms') {{'active'}} @endif" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsCMS" aria-expanded="false" aria-controls="collapseLayouts">
            <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
            CMS
            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
          </a>
          <div class="collapse @if(Route::currentRouteName()=='admin.add-cms' || Route::currentRouteName()=='admin.cmslist' || Route::currentRouteName()=='admin.edit-cms') {{'show'}} @endif" id="collapseLayoutsCMS" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
            <nav class="sb-sidenav-menu-nested nav">
              <a class="nav-link @if(Route::currentRouteName()=='admin.add-cms') {{'active'}} @endif" href="{{route('admin.add-cms') }}">Add CMS</a>
              <a class="nav-link @if(Route::currentRouteName()=='admin.cmslist' || Route::currentRouteName()=='admin.edit-cms') {{'active'}} @endif" href="{{ route('admin.cmslist') }}">View CMS</a>
            </nav>
          </div>
          
          <div class="sb-sidenav-menu-heading">Manage Photo Gallery</div>
          <a class="nav-link collapsed @if(Route::currentRouteName()=='admin.add-photogallery' || Route::currentRouteName()=='admin.photogallerylist' || Route::currentRouteName()=='admin.edit-photogallery') {{'active'}} @endif" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayoutsPhotoGallery" aria-expanded="false" aria-controls="collapseLayouts">
            <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
            Photo Gallery
            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
          </a>
          <div class="collapse @if(Route::currentRouteName()=='admin.add-photogallery' || Route::currentRouteName()=='admin.photogallerylist' || Route::currentRouteName()=='admin.edit-photogallery') {{'show'}} @endif" id="collapseLayoutsPhotoGallery" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
            <nav class="sb-sidenav-menu-nested nav">
              <a class="nav-link @if(Route::currentRouteName()=='admin.add-photogallery') {{'active'}} @endif" href="{{ route('admin.add-photogallery') }}">Add Photo Gallery</a>
              <a class="nav-link @if(Route::currentRouteName()=='admin.photogallerylist' || Route::currentRouteName()=='admin.edit-photogallery') {{'active'}} @endif" href="{{ route('admin.photogallerylist') }}">View Photo Gallery</a>
            </nav>
          </div>
          --}} 
           <!-- <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePages" aria-expanded="false" aria-controls="collapsePages">
                      <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                      Pages
                      <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                  </a>
                  <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                      <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                          <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuth" aria-expanded="false" aria-controls="pagesCollapseAuth">
                              Authentication
                              <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                          </a>
                          <div class="collapse" id="pagesCollapseAuth" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                              <nav class="sb-sidenav-menu-nested nav">
                                  <a class="nav-link" href="login.html">Login</a>
                                  <a class="nav-link" href="register.html">Register</a>
                                  <a class="nav-link" href="password.html">Forgot Password</a>
                              </nav>
                          </div>
                          <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseError" aria-expanded="false" aria-controls="pagesCollapseError">
                              Error
                              <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                          </a>
                          <div class="collapse" id="pagesCollapseError" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                              <nav class="sb-sidenav-menu-nested nav">
                                  <a class="nav-link" href="401.html">401 Page</a>
                                  <a class="nav-link" href="404.html">404 Page</a>
                                  <a class="nav-link" href="500.html">500 Page</a>
                              </nav>
                          </div>
                      </nav>
                  </div>
                  <div class="sb-sidenav-menu-heading">Addons</div>
                  <a class="nav-link" href="charts.html">
                      <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                      Charts
                  </a>
                  <a class="nav-link" href="tables.html">
                      <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                      Tables
                  </a> -->
        </div>
      </div>
      <div class="sb-sidenav-footer">
        <div class="small">Logged in as:</div>
        Admin User 
      </div>
    </nav>
  </div>
  <div id="layoutSidenav_content">
    <main>
      @yield('unique-content')
    </main>
    <footer class="py-4 bg-light mt-auto">
      <div class="container-fluid px-4">
        <div class="d-flex align-items-center justify-content-between small">
          <div class="text-muted">Copyright &copy; Your Website {{ date('Y')}}</div>
          <div>
            <a href="#">Privacy Policy</a>
            &middot;
            <a href="#">Terms &amp; Conditions</a>
          </div>
        </div>
      </div>
    </footer>
  </div>
</div>