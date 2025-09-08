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
            <div id="posts" class="page-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="m-0 text-dark">Posts</h1>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPostModal">Create New Post</button>
                </div>
                <div class="card">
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
                    <div class="card-header-custom">
                        Post List
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Title</th>
                                        <th>Author</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($data as $datum)
                                        @php
                                          $color=['badge-draft', 'badge-published']
                                        @endphp
                                        <tr>
                                          <td><span class="text-capitalize">{{ $datum->title }}</span></td>
                                          <td><span class="text-capitalize">{{ $datum->author }}</span></td>
                                          <td>
                                            <span class="badge {{ $color[intval($datum->publish)] }}">
                                              @if ($datum->publish==1 || $datum->publish=='1')
                                                publish
                                              @else
                                                draft
                                              @endif
                                            </span>
                                          </td>
                                          <td>{{ date('M, d Y') }}</td>
                                          <td>
                                              <div class="d-flex gap-2">
                                                  <a href="{{ route('admin.edit.post', ['id'=>$datum->id]) }}" class="btn btn-sm btn-info text-white">Edit</a>
                                                  <a href="{{ route('admin.delete.post', ['id'=>$datum->id]) }}" class="btn btn-sm btn-danger">Delete</a>
                                              </div>
                                          </td>
                                    </tr>
                                    @empty

                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div id="users" class="page-content d-none">
                <h1 class="mb-4">Users</h1>
                <p>This is the users management section.</p>
            </div>

            <div id="settings" class="page-content d-none">
                <h1 class="mb-4">Settings</h1>
                <p>This is the settings management section.</p>
            </div>
        </div>
    </div>
</div>

<!-- Create Post Modal -->
<div class="modal fade" id="createPostModal" tabindex="-1" aria-labelledby="createPostModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="createPostModalLabel">Create New Post</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form method="POST" action="{{ route('admin.post') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="postTitle" class="form-label">Post Title</label>
                        <input required type="text" name="title" class="form-control rounded-3" id="postTitle" placeholder="Enter post title">
                    </div>
                    <div class="mb-3">
                        <label for="postContent" class="form-label">Content</label>
                        <textarea required name="content" class="form-control rounded-3" id="postContent" rows="10" placeholder="Write your post content here..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="postAuthor" class="form-label">Author</label>
                        <input required name="author" type="text" class="form-control rounded-3" id="postAuthor" placeholder="Enter author name">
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
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
