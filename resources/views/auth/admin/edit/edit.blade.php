<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Admin Panel</title>
    <!-- Google Fonts - Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons for a better look -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('assets/admin/auth/dashboard/dashboard.css') }}">
</head>
<body>

<div class="container-fluid">
    <div class="row flex-nowrap">
        <!-- Sidebar -->
        @include('auth.admin.layouts.sidebar')

        <!-- Main Content -->
        <div class="col py-3 main-content">
            <form method="POST" action="{{ route('admin.edit') }}">
                    @csrf
                    @if (session('error'))
                      <div class="alert alert-danger" role="alert">
                        {{ session('error') }}
                      </div>
                    @endif
                    @if (session('msg'))
                      <div class="alert alert-success" role="alert">
                        {{ session('msg') }}
                      </div>
                    @endif
                    <input type="hidden" name="id" value="{{ $data[0]->id }}">
                    <div class="mb-3">
                        <label for="postTitle" class="form-label">Post Title</label>
                        <input value="{{ $data[0]->title }}" required type="text" name="title" class="form-control rounded-3" id="postTitle" placeholder="Enter post title">
                    </div>
                    <div class="mb-3">
                        <label for="postContent" class="form-label">Content</label>
                        <textarea required name="content" class="form-control rounded-3" id="postContent" rows="10" placeholder="Write your post content here...">{{ $data[0]->content }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="postAuthor" class="form-label">Author</label>
                        <input value="{{ $data[0]->author }}" required name="author" type="text" class="form-control rounded-3" id="postAuthor" placeholder="Enter author name">
                    </div>
                    <div class="mb-3">
                        <input type="checkbox" name="draft" value="1" id="draft">
                        <label for="draft">Save to draft</label>
                    </div>
                    <div class="text-center">
                        <input type="submit" name="post" value="Save Post" class="btn btn-primary rounded-pill" />
                    </div>
                </form>


        </div>
    </div>
</div>


<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
