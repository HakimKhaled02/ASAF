<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Program - Admin Panel</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/OLYMPIA_EDU_2.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/OLYMPIA_EDU_2.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/OLYMPIA_EDU_2.png') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Optima', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
        }

        .admin-header {
            background: #0f172a;
            color: white;
            padding: 1.5rem 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .admin-header-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-header h1 {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .admin-header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .admin-btn {
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .admin-btn-primary {
            background: #3b82f6;
            color: white;
        }

        .admin-btn-primary:hover {
            background: #2563eb;
        }

        .admin-btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .admin-btn-secondary:hover {
            background: white;
            color: #0f172a;
        }

        .admin-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem;
        }

        .admin-form-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .admin-form-group {
            margin-bottom: 1.5rem;
        }

        .admin-form-group label {
            display: block;
            color: #334155;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .admin-form-group input,
        .admin-form-group select,
        .admin-form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .admin-form-group input:focus,
        .admin-form-group select:focus,
        .admin-form-group textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .admin-form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .admin-form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .admin-form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
        }

        .admin-error {
            color: #ef4444;
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }

        @media (max-width: 768px) {
            .admin-container {
                padding: 1rem;
            }

            .admin-form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <div class="admin-header-content">
            <h1>Add New Program</h1>
            <div class="admin-header-actions">
                <a href="{{ route('admin.programs.index') }}" class="admin-btn admin-btn-secondary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                    </svg>
                    Back to Programs
                </a>
            </div>
        </div>
    </div>

    <div class="admin-container">
        <div class="admin-form-card">
            <form method="POST" action="{{ route('admin.programs.store') }}">
                @csrf

                <div class="admin-form-group">
                    <label for="title">Program Title *</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required>
                    @error('title')
                        <div class="admin-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="slug">Slug * (e.g., program-name)</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug') }}" pattern="[a-z0-9-]+" required>
                    <small style="color: #64748b; font-size: 0.85rem;">Only lowercase letters, numbers, and hyphens allowed</small>
                    @error('slug')
                        <div class="admin-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="description">Short Description *</label>
                    <textarea id="description" name="description" required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="admin-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Accounting" {{ old('category') == 'Accounting' ? 'selected' : '' }}>Accounting</option>
                            <option value="Finance" {{ old('category') == 'Finance' ? 'selected' : '' }}>Finance</option>
                        </select>
                        @error('category')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="admin-form-group">
                        <label for="type">Type *</label>
                        <input type="text" id="type" name="type" value="{{ old('type') }}" placeholder="e.g., Executive, MQA, ACCA" required>
                        @error('type')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-group">
                        <label for="level">Level *</label>
                        <input type="text" id="level" name="level" value="{{ old('level') }}" placeholder="e.g., Bachelor, Master, PhD" required>
                        @error('level')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="admin-form-group">
                        <label for="duration">Duration *</label>
                        <input type="text" id="duration" name="duration" value="{{ old('duration') }}" placeholder="e.g., 3 Years" required>
                        @error('duration')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-group">
                        <label for="price">Price (RM) *</label>
                        <input type="number" id="price" name="price" value="{{ old('price') }}" min="0" step="0.01" required>
                        @error('price')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="admin-form-group">
                        <label for="certification">Certification *</label>
                        <input type="text" id="certification" name="certification" value="{{ old('certification') }}" required>
                        @error('certification')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-group">
                        <label for="start_date">Start Date *</label>
                        <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                        @error('start_date')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="admin-form-group">
                        <label for="end_date">End Date *</label>
                        <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}" required>
                        @error('end_date')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-group">
                        <label for="instructor">Instructor Name *</label>
                        <input type="text" id="instructor" name="instructor" value="{{ old('instructor') }}" required>
                        @error('instructor')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="admin-form-group">
                        <label for="instructor_company">Instructor Company *</label>
                        <input type="text" id="instructor_company" name="instructor_company" value="{{ old('instructor_company') }}" required>
                        @error('instructor_company')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="admin-form-group">
                    <label for="content">Full Content/Description *</label>
                    <textarea id="content" name="content" required>{{ old('content') }}</textarea>
                    @error('content')
                        <div class="admin-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="admin-form-actions">
                    <a href="{{ route('admin.programs.index') }}" class="admin-btn admin-btn-secondary">Cancel</a>
                    <button type="submit" class="admin-btn admin-btn-primary">Create Program</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

