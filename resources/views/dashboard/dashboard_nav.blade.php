@php
use Illuminate\Support\Facades\URL;

$currentUrl = URL::current();
$baseUrl = URL::to('/');

// Remove the base URL from the current URL
$urlAfterDashboard = str_replace($baseUrl . '/dashboard', '', $currentUrl);

// Ensure $urlAfterDashboard does not start with a "/"
$urlAfterDashboard = ltrim($urlAfterDashboard, '/');

// Split the URL path by "/"
$urlSegments = explode('/', $urlAfterDashboard);

// Get the first segment after "dashboard"
$urlAfterDashboard = $urlSegments[0] ?? 'dashboard'; // Set to 'dashboard' if there are no segments
@endphp
<div class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary">
    <div class="offcanvas-md offcanvas-end bg-body-tertiary" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="sidebarMenuLabel">Company name</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body d-md-flex flex-column p-0 pt-lg-3 overflow-y-auto">
        <ul class="nav flex-column">
          <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 {{ $urlAfterDashboard == null ? 'active' : '' }}" aria-current="page" href="{{ route('dashboard') }}">
                <svg fill="#000000" width="15px" height="15px" viewBox="0 0 36 36" version="1.1"  preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                  <title>dashboard-line</title>
                  <path class="clr-i-outline clr-i-outline-path-1" d="M25.18,12.32l-5.91,5.81a3,3,0,1,0,1.41,1.42l5.92-5.81Z"></path><path class="clr-i-outline clr-i-outline-path-2" d="M18,4.25A16.49,16.49,0,0,0,5.4,31.4l.3.35H30.3l.3-.35A16.49,16.49,0,0,0,18,4.25Zm11.34,25.5H6.66a14.43,14.43,0,0,1-3.11-7.84H7v-2H3.55A14.41,14.41,0,0,1,7,11.29l2.45,2.45,1.41-1.41L8.43,9.87A14.41,14.41,0,0,1,17,6.29v3.5h2V6.3a14.47,14.47,0,0,1,13.4,13.61H28.92v2h3.53A14.43,14.43,0,0,1,29.34,29.75Z"></path>
                  <rect x="0" y="0" width="36" height="36" fill-opacity="0"/>
              </svg>
              Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 {{ $urlAfterDashboard == 'events' ? 'active' : '' }}" href="{{ route('events') }}">
                <svg fill="#000000" width="15px" height="15px" viewBox="0 0 36 36" version="1.1"  preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                  <title>event-line</title>
                  <path class="clr-i-outline clr-i-outline-path-1" d="M16.17,25.86,10.81,20.5a1,1,0,0,1,1.41-1.41L16.17,23l8.64-8.64a1,1,0,0,1,1.41,1.41Z"></path><path class="clr-i-outline clr-i-outline-path-2" d="M32.25,6H29V8h3V30H4V8H7V6H3.75A1.78,1.78,0,0,0,2,7.81V30.19A1.78,1.78,0,0,0,3.75,32h28.5A1.78,1.78,0,0,0,34,30.19V7.81A1.78,1.78,0,0,0,32.25,6Z"></path><path class="clr-i-outline clr-i-outline-path-3" d="M10,10a1,1,0,0,0,1-1V3A1,1,0,0,0,9,3V9A1,1,0,0,0,10,10Z"></path><path class="clr-i-outline clr-i-outline-path-4" d="M26,10a1,1,0,0,0,1-1V3a1,1,0,0,0-2,0V9A1,1,0,0,0,26,10Z"></path><rect class="clr-i-outline clr-i-outline-path-5" x="13" y="6" width="10" height="2"></rect>
                  <rect x="0" y="0" width="36" height="36" fill-opacity="0"/>
              </svg>
              Events
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2" href="#">
              <svg fill="#000000" width="15px" height="15px" viewBox="0 0 16 16" id="request-approval-16px" xmlns="http://www.w3.org/2000/svg">
                  <path id="Path_47" data-name="Path 47" d="M-19,12a2,2,0,0,0,2-2,2,2,0,0,0-2-2,2,2,0,0,0-2,2A2,2,0,0,0-19,12Zm0-3a1,1,0,0,1,1,1,1,1,0,0,1-1,1,1,1,0,0,1-1-1A1,1,0,0,1-19,9Zm2.5,4h-5A2.5,2.5,0,0,0-24,15.5,1.5,1.5,0,0,0-22.5,17h7A1.5,1.5,0,0,0-14,15.5,2.5,2.5,0,0,0-16.5,13Zm1,3h-7a.5.5,0,0,1-.5-.5A1.5,1.5,0,0,1-21.5,14h5A1.5,1.5,0,0,1-15,15.5.5.5,0,0,1-15.5,16ZM-8,3.5v5A2.5,2.5,0,0,1-10.5,11h-2.793l-1.853,1.854A.5.5,0,0,1-15.5,13a.489.489,0,0,1-.191-.038A.5.5,0,0,1-16,12.5v-2a.5.5,0,0,1,.5-.5.5.5,0,0,1,.5.5v.793l1.146-1.147A.5.5,0,0,1-13.5,10h3A1.5,1.5,0,0,0-9,8.5v-5A1.5,1.5,0,0,0-10.5,2h-7A1.5,1.5,0,0,0-19,3.5v3a.5.5,0,0,1-.5.5.5.5,0,0,1-.5-.5v-3A2.5,2.5,0,0,1-17.5,1h7A2.5,2.5,0,0,1-8,3.5Zm-6.854,4.354-2-2a.5.5,0,0,1,0-.708.5.5,0,0,1,.708,0L-14.5,6.793l2.646-2.647a.5.5,0,0,1,.708,0,.5.5,0,0,1,0,.708l-3,3A.5.5,0,0,1-14.5,8,.5.5,0,0,1-14.854,7.854Z" transform="translate(24 -1)"/>
                </svg>
              User Request
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2" href="#">
              <svg width="15px" height="15px" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><path clip-rule="evenodd" d="M26.9648 24.2849C26.9484 25.1008 26.4772 25.6733 25.7981 25.804C25.5313 25.9298 25.2338 26 24.92 26H3.08005C1.93127 26 1 25.0587 1 23.8975V9.18008C1 8.01891 1.93127 7.07759 3.08004 7.07759H4.79675C5.01766 7.07759 5.19675 6.8985 5.19675 6.67758L5.19665 3.59183C5.19662 2.46502 6.05341 1.78789 7.13478 2.0601L24.8817 6.52747C25.6294 6.71569 26.2936 7.30816 26.6607 8.02877C26.8752 8.3595 27 8.75506 27 9.18008V23.8975C27 24.0298 26.9879 24.1593 26.9648 24.2849ZM7.60619 7.07759C7.38528 7.07759 7.2062 6.89852 7.20619 6.67761L7.20613 4.68512C7.20612 4.42461 7.45115 4.23361 7.70377 4.2972L17.9665 6.88062C18.0808 6.90938 18.06 7.07759 17.9421 7.07759H7.60619ZM24.42 9.18008C24.6961 9.18008 24.92 9.40394 24.92 9.68008V13.5H21.4999C20.4786 13.5 19.6391 13.893 19.0651 14.5388C18.5074 15.1662 18.25 15.9744 18.25 16.75C18.25 17.5255 18.5074 18.3338 19.065 18.9612C19.6391 19.607 20.4785 20 21.4999 20H24.92V23.3975C24.92 23.6737 24.6961 23.8975 24.42 23.8975H3.58004C3.3039 23.8975 3.08004 23.6737 3.08004 23.3975V9.68008C3.08004 9.40394 3.3039 9.18008 3.58004 9.18008H24.42ZM24.92 18L24.92 15.5H21.4999C21.0213 15.5 20.7359 15.6695 20.5599 15.8675C20.3676 16.0838 20.25 16.4006 20.25 16.75C20.25 17.0995 20.3676 17.4162 20.5599 17.6325C20.7358 17.8305 21.0213 18 21.4999 18H24.92Z" fill="#000000" fill-rule="evenodd"/></svg>
              Payments
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2" href="#">
              <svg class="bi"><use xlink:href="#graph-up"></use></svg>
              Reports
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2" href="#">
              <svg class="bi"><use xlink:href="#puzzle"></use></svg>
              Integrations
            </a>
          </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-body-secondary text-uppercase">
          <span>Saved reports</span>
          <a class="link-secondary" href="#" aria-label="Add a new report">
            <svg class="bi"><use xlink:href="#plus-circle"></use></svg>
          </a>
        </h6>
        <ul class="nav flex-column mb-auto">
          <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2" href="#">
              <svg class="bi"><use xlink:href="#file-earmark-text"></use></svg>
              Current month
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2" href="#">
              <svg class="bi"><use xlink:href="#file-earmark-text"></use></svg>
              Last quarter
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2" href="#">
              <svg class="bi"><use xlink:href="#file-earmark-text"></use></svg>
              Social engagement
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2" href="#">
              <svg class="bi"><use xlink:href="#file-earmark-text"></use></svg>
              Year-end sale
            </a>
          </li>
        </ul>

        <hr class="my-3">

        <ul class="nav flex-column mb-auto">
          <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2" href="#">
              <svg class="bi"><use xlink:href="#gear-wide-connected"></use></svg>
              Settings
            </a>
          </li>
          
        </ul>
      </div>
    </div>
  </div>