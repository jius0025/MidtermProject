<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: #f4f6f9;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .table th {
            background: #0d6efd;
            color: white;
        }

        /* HEADER STYLE */
        .university-header {
            background: #0d6efd;
            color: white;
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .university-header img {
            height: 65px;
            width: auto;
        }

        .university-text h4 {
            margin: 0;
            font-weight: bold;
        }

        .university-text p {
            margin: 0;
            font-size: 14px;
            opacity: 0.9;
        }
    </style>
</head>

<body>

<!-- ================= HEADER ================= -->
<div class="university-header">
    <div class="container d-flex justify-content-center align-items-center text-center">

        <div class="d-flex align-items-center gap-3">

            <!-- LOGO -->
            <img src="{{ asset('assets/logo.png') }}"
                 alt="PSU Logo"
                 style="height: 75px; width: auto;">

            <!-- TEXT -->
            <div>
                <h2 class="mb-0"
                    style="font-family: 'Old English Text MT', serif; font-size: 34px;">
                    Pangasinan State University
                </h2>

                <p class="mb-0 fs-6">
                    Region's Premier University of Choice
                </p>
            </div>

        </div>

    </div>
</div>

<div class="container py-5">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Student Management</h2>
    
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">
            + Add Student
        </button>
    </div>

    <!-- SUCCESS ALERT -->
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#0d6efd'
            });
        </script>
    @endif

    <!-- ERROR ALERT -->
    @if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Email Already Exists!',
            text: '{{ $errors->first() }}',
            confirmButtonColor: '#d33'
        });
    </script>
    @endif

    <!-- TABLE -->
    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Age</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($students as $student)
                    <tr>
                        <td class="fw-semibold">
                            {{ $student->first_name }} {{ $student->last_name }}
                        </td>

                        <td>{{ $student->email }}</td>

                        <td>
                          {{ \Carbon\Carbon::parse($student->birthdate)->age }} years old
                        </td>

                        <td>
                        <button class="btn btn-outline-primary btn-sm px-4"
                            data-bs-toggle="modal"
                            data-bs-target="#viewStudentModal{{ $student->id }}">
                            View
                        </button>
                        </td>
                    </tr>

                    <!-- VIEW + EDIT MODAL -->
                    <div class="modal fade" id="viewStudentModal{{ $student->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <form method="POST" action="{{ route('students.update', $student->id) }}">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-header">
                                        <h5 class="modal-title">Student Details</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <label class="mt-2"><b>First Name</b></label>
                                        <input type="text" name="first_name" class="form-control mb-2"
                                               value="{{ $student->first_name }}" required>

                                        <label class="mt-2"><b>Last Name</b></label>
                                        <input type="text" name="last_name" class="form-control mb-2"
                                               value="{{ $student->last_name }}" required>

                                        <label class="mt-2"><b>Email Address</b></label>
                                        <input type="email" name="email" class="form-control mb-2"
                                               value="{{ $student->email }}" required>

                                        <label class="mt-2"><b>Birthdate</b></label>
                                        <input type="date" name="birthdate" class="form-control mb-2"
                                               value="{{ $student->birthdate }}" required>

                                        <label class="mt-2"><b>Age</b></label>
                                        <input type="text" class="form-control mb-2"
                                               value="{{ \Carbon\Carbon::parse($student->birthdate)->age }} years old"
                                               readonly>
                                    </div>

                                    <div class="modal-footer">

                                        <button type="submit" class="btn btn-primary">
                                            Update
                                        </button>

                                </form>

                                <!-- ✅ FIXED DELETE -->
                                <form action="{{ route('students.destroy', $student->id) }}"
                                      method="POST"
                                      class="delete-form">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger delete-btn">
                                        Delete
                                    </button>
                                </form>

                                <button class="btn btn-secondary" data-bs-dismiss="modal">
                                    Close
                                </button>

                                    </div>

                            </div>
                        </div>
                    </div>

                @endforeach
                </tbody>

            </table>
        </div>

        
    </div>
    <!-- PAGINATION -->
    <div class="d-flex justify-content-center mt-4 ">
        {{ $students->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- ADD STUDENT MODAL -->
<div class="modal fade" id="addStudentModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST" action="{{ route('students.store') }}">
        @csrf

        <div class="modal-header">
          <h5 class="modal-title">Add Student</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

             <label><b>First Name</b></label>
            <input type="text" name="first_name" class="form-control mb-2" placeholder="First Name" required>
            
            <label><b>Last Name</b></label>
            <input type="text" name="last_name" class="form-control mb-2" placeholder="Last Name" required>
           
            <label><b>Email</b></label>
            <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

            <label><b>Password</b></label>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

            <label><b>Birthdate</b></label>
            <input type="date" name="birthdate" class="form-control mb-2" required>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save Student</button>
        </div>

      </form>

    </div>
  </div>
</div>

<!-- BOOTSTRAP -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SWEET ALERT DELETE -->
<script>
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            text: "This student will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>

</body>
</html>