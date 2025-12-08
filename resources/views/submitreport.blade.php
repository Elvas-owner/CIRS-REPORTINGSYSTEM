<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CIRS - Submit Report</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- External CSS -->
  <link rel="stylesheet" href="{{ asset('CSS/SubmitReport.css') }}">
</head>

<body>
  <!-- Header -->
  <header class="app-header py-3">
    <div class="container-fluid px-4 d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center gap-2">
        <img src="{{ asset('Images/cirslogo.png') }}" width="40" height="40">
        <span class="fw-semibold">Community Infrastructure Reporting System</span>
      </div>

      @auth
      <div class="profile-dropdown" id="profileDropdown">
        <div class="d-flex align-items-center gap-2">
          <span class="rounded-circle profile-avatar d-flex align-items-center justify-content-center" style="width:28px;height:28px;background:#d1d5db;color:#6b7280;font-weight:600;">
            {{ strtoupper(substr(Auth::user()->first_name, 0, 1)) }}
          </span>
          <span class="fw-semibold" id="headerUsername">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
          <i class="bi bi-caret-down-fill"></i>
        </div>

        <div class="dropdown-menu" id="dropdownMenu" style="display: none;">
          <a class="dropdown-item" href="{{ route('profile.edit') }}">
            <i class="bi bi-person me-2"></i> Profile
            </a>
        <a class="dropdown-item" href="{{ route('settings') }}">
                <i class="bi bi-gear me-2"></i> Settings
        </a>
          <div class="dropdown-divider"></div>
          <form method="POST" action="{{ route('logout') }}" id="logoutForm">
            @csrf
            <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
              <i class="bi bi-box-arrow-right me-2"></i>Logout
            </a>
          </form>
        </div>
      </div>
      @endauth
    </div>
  </header>

  <div class="container-fluid px-0">
    <div class="row g-0" style="margin-top:64px;">

      <!-- Sidebar -->
      <aside class="sidebar p-3">
        <nav class="nav flex-column gap-1 flex-grow-1">
          <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="bi bi-house-door"></i> Dashboard
          </a>
          <a class="nav-link active" href="{{ route('submit.report') }}">
            <i class="bi bi-upload"></i> Submit Report
          </a>
          <a class="nav-link" href="{{ route('reports.track') }}">
            <i class="bi bi-bar-chart"></i> Track Report
          </a>
          <a class="nav-link" href="{{ route('profile.edit') }}">
            <i class="bi bi-person"></i> Profile
          </a>
        </nav>
        <form method="POST" action="{{ route('logout') }}" id="sidebarLogoutForm">
          @csrf
          <a class="nav-link logout mt-auto" href="#" onclick="event.preventDefault(); document.getElementById('sidebarLogoutForm').submit();">
            <i class="bi bi-box-arrow-right"></i> Logout
          </a>
        </form>
      </aside>

      <!-- Main Content -->
      <main class="content-wrap">
        <div class="container-fluid">
          <div class="form-card">

            <h3 class="mb-4">Submit New Report</h3>

            <form id="reportForm" 
                action="{{ route('report.store') }}" 
                method="POST" 
                enctype="multipart/form-data" 
                novalidate>
                @csrf

              <div class="mb-3">
                <label class="form-label">Report Title</label>
                <input id="title" name="title" class="form-control" required>
                <div class="invalid-feedback">Enter a report title.</div>
              </div>

              <div class="mb-3">
                <label class="form-label">Category</label>
                <select id="category" name="category" class="form-select" required>
                  <option value="">Select category</option>
                  <option value="street-lights">Street Lights</option>
                  <option value="roads">Roads & Sidewalks</option>
                  <option value="parks">Parks & Recreation</option>
                  <option value="traffic">Traffic Lights</option>
                  <option value="drainage">Drainage</option>
                  <option value="other">Other</option>
                </select>
                <div class="invalid-feedback">Choose a category.</div>
              </div>

              <div class="mb-3">
                <label class="form-label">Priority</label>
                <select id="priority" name="priority" class="form-select" required>
                  <option value="">Select priority</option>
                  <option value="low">Low</option>
                  <option value="medium">Medium</option>
                  <option value="high">High</option>
                  <option value="emergency">Emergency</option>
                </select>
                <div class="invalid-feedback">Choose a priority.</div>
              </div>

              <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea id="description" name="description" class="form-control" rows="4" required></textarea>
                <div class="invalid-feedback">Enter description.</div>
              </div>

              <div class="mb-3">
                <label class="form-label">Location</label>
                <input id="location" name="location" class="form-control" required>
                <div class="invalid-feedback">Enter location.</div>

                <button type="button" id="getLocationBtn" class="btn btn-sm btn-outline-secondary mt-2">
                  Use Current Location
                </button>
              </div>

              <!-- Dropzone -->
              <div class="mb-4">
                <label class="form-label">Upload Photo (Optional)</label>

                <div id="dropzone" class="dropzone">
                  <div id="dropzone-content">
                    <i class="bi bi-image" style="font-size: 2rem;"></i>
                    <p class="small mt-2">Drag & drop or <a href="#" id="browse-link">browse</a></p>
                  </div>
                  <img id="image-preview" class="image-preview">
                </div>

                <input type="file" id="image-input" name="image" accept="image/*" hidden>
              </div>

              <button type="submit" id="submit-btn" class="btn btn-primary w-100">
                Submit Report
              </button>

            </form>

          </div>
        </div>
      </main>
    </div>
  </div>

  <!-- Toast Container -->
  <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
    <!-- Toasts will be inserted here -->
  </div>

  <!-- JavaScript -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Profile dropdown toggle
      const profileDropdown = document.getElementById('profileDropdown');
      const dropdownMenu = document.getElementById('dropdownMenu');
      
      if (profileDropdown) {
        profileDropdown.addEventListener('click', function(e) {
          e.stopPropagation();
          if (dropdownMenu.style.display === 'block') {
            dropdownMenu.style.display = 'none';
          } else {
            dropdownMenu.style.display = 'block';
          }
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function() {
          dropdownMenu.style.display = 'none';
        });
        
        // Prevent dropdown close when clicking inside dropdown
        dropdownMenu.addEventListener('click', function(e) {
          e.stopPropagation();
        });
      }

      // Form validation
      const form = document.getElementById('reportForm');
      if (form) {
        form.addEventListener('submit', function(event) {
          if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
          }
          
          form.classList.add('was-validated');
          
          if (form.checkValidity()) {
            // Show success toast
            showToast('Report submitted successfully!', 'success');
            // Reset form after submission
            setTimeout(() => {
              form.reset();
              form.classList.remove('was-validated');
              // Clear image preview
              const imagePreview = document.getElementById('image-preview');
              const dropzone = document.getElementById('dropzone');
              const dropzoneContent = document.getElementById('dropzone-content');
              if (imagePreview) {
                imagePreview.style.display = 'none';
                imagePreview.src = '';
              }
              if (dropzone) {
                dropzone.classList.remove('has-image');
              }
              if (dropzoneContent) {
                dropzoneContent.style.display = 'block';
              }
            }, 2000);
          }
        }, false);
      }

      // Image upload functionality
      const dropzone = document.getElementById('dropzone');
      const imageInput = document.getElementById('image-input');
      const imagePreview = document.getElementById('image-preview');
      const browseLink = document.getElementById('browse-link');
      const dropzoneContent = document.getElementById('dropzone-content');

      if (browseLink) {
        browseLink.addEventListener('click', function(e) {
          e.preventDefault();
          imageInput.click();
        });
      }

      if (dropzone) {
        // Click to select file
        dropzone.addEventListener('click', function() {
          imageInput.click();
        });

        // Drag and drop
        dropzone.addEventListener('dragover', function(e) {
          e.preventDefault();
          this.classList.add('dragover');
        });

        dropzone.addEventListener('dragleave', function() {
          this.classList.remove('dragover');
        });

        dropzone.addEventListener('drop', function(e) {
          e.preventDefault();
          this.classList.remove('dragover');
          
          const file = e.dataTransfer.files[0];
          if (file && file.type.startsWith('image/')) {
            handleImageFile(file);
          }
        });
      }

      if (imageInput) {
        imageInput.addEventListener('change', function() {
          if (this.files && this.files[0]) {
            handleImageFile(this.files[0]);
          }
        });
      }

      function handleImageFile(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          if (imagePreview) {
            imagePreview.src = e.target.result;
            imagePreview.style.display = 'block';
          }
          if (dropzoneContent) {
            dropzoneContent.style.display = 'none';
          }
          if (dropzone) {
            dropzone.classList.add('has-image');
          }
        };
        reader.readAsDataURL(file);
      }

      // Get current location and convert to address
        const getLocationBtn = document.getElementById('getLocationBtn');
        const locationInput = document.getElementById('location');

        if (getLocationBtn && locationInput) {
            getLocationBtn.addEventListener("click", function () {

                if (!navigator.geolocation) {
                    alert("Geolocation is not supported by your browser.");
                    return;
                }

                getLocationBtn.disabled = true;
                getLocationBtn.innerHTML = `
                    <span class="spinner-border spinner-border-sm"></span> Getting location...
                `;

                navigator.geolocation.getCurrentPosition(async function (pos) {
                    const lat = pos.coords.latitude;
                    const lng = pos.coords.longitude;

                    try {
                        // Reverse Geocoding API (OpenStreetMap - FREE)
                        const url = `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`;
                        const response = await fetch(url);
                        const data = await response.json();

                        const address = data.display_name ?? `Lat: ${lat}, Lng: ${lng}`;

                        locationInput.value = address;

                        getLocationBtn.disabled = false;
                        getLocationBtn.innerHTML = "Use Current Location";

                        showToast("Location address retrieved!", "success");

                    } catch (e) {
                        console.log("Reverse geocoding error:", e);

                        locationInput.value = `Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)}`;
                        getLocationBtn.disabled = false;
                        getLocationBtn.innerHTML = "Use Current Location";

                        showToast("Unable to convert location to address.", "error");
                    }

                }, function (error) {
                    console.error(error);
                    locationInput.value = "";
                    getLocationBtn.disabled = false;
                    getLocationBtn.innerHTML = "Use Current Location";

                    showToast("Unable to get location.", "error");
                });
            });
        }

      // Toast function
      function showToast(message, type = 'info') {
        const toastContainer = document.querySelector('.toast-container');
        if (!toastContainer) return;
        
        const toastId = 'toast-' + Date.now();
        const bgColor = type === 'success' ? 'bg-success' : type === 'error' ? 'bg-danger' : 'bg-info';
        
        const toastHTML = `
          <div id="${toastId}" class="toast align-items-center text-white ${bgColor} border-0" role="alert">
            <div class="d-flex">
              <div class="toast-body">
                ${message}
              </div>
              <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
          </div>
        `;
        
        toastContainer.insertAdjacentHTML('beforeend', toastHTML);
        
        const toastElement = document.getElementById(toastId);
        const toast = new bootstrap.Toast(toastElement, { delay: 3000 });
        toast.show();
        
        // Remove toast after it's hidden
        toastElement.addEventListener('hidden.bs.toast', function() {
          this.remove();
        });
      }
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>