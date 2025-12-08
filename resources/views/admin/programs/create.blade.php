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
                    <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="e.g., 6200 BEAA - Bachelor Executive in Accounting Administration" required>
                    <small style="color: #64748b; font-size: 0.85rem;">This will be displayed as the main program title on the program details page</small>
                    @error('title')
                        <div class="admin-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="slug">URL Slug *</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug') }}" pattern="[a-z0-9-]+" placeholder="e.g., bachelor-executive-accounting" required>
                    <small style="color: #64748b; font-size: 0.85rem;">Used in the program URL. Only lowercase letters, numbers, and hyphens allowed</small>
                    @error('slug')
                        <div class="admin-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="description">Program Description *</label>
                    <textarea id="description" name="description" placeholder="Brief description shown on homepage and program cards" required>{{ old('description') }}</textarea>
                    <small style="color: #64748b; font-size: 0.85rem;">This description appears on the homepage program cards and hero section</small>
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
                        <small style="color: #64748b; font-size: 0.85rem;">Shown in Program Information section</small>
                        @error('category')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="admin-form-group">
                        <label for="type">Program Type *</label>
                        <select id="type" name="type" required>
                            <option value="">Select Type</option>
                            <option value="Executive" {{ old('type') == 'Executive' ? 'selected' : '' }}>Executive</option>
                            <option value="MQA" {{ old('type') == 'MQA' ? 'selected' : '' }}>MQA</option>
                            <option value="Certified" {{ old('type') == 'Certified' ? 'selected' : '' }}>Certified</option>
                            <option value="ACCA" {{ old('type') == 'ACCA' ? 'selected' : '' }}>ACCA</option>
                        </select>
                        <small style="color: #64748b; font-size: 0.85rem;">Shown as badge on program cards</small>
                        @error('type')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-group">
                        <label for="level">Program Level *</label>
                        <select id="level" name="level" required>
                            <option value="">Select Level</option>
                            <option value="Bachelor" {{ old('level') == 'Bachelor' ? 'selected' : '' }}>Bachelor</option>
                            <option value="Master" {{ old('level') == 'Master' ? 'selected' : '' }}>Master</option>
                            <option value="PhD" {{ old('level') == 'PhD' ? 'selected' : '' }}>PhD</option>
                            <option value="Diploma" {{ old('level') == 'Diploma' ? 'selected' : '' }}>Diploma</option>
                            <option value="Certificate" {{ old('level') == 'Certificate' ? 'selected' : '' }}>Certificate</option>
                        </select>
                        <small style="color: #64748b; font-size: 0.85rem;">Shown in hero section and Program Information</small>
                        @error('level')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="admin-form-group">
                        <label for="duration">Duration *</label>
                        <input type="text" id="duration" name="duration" value="{{ old('duration') }}" placeholder="e.g., 3 Years, 2 Years, 1 Year" required>
                        <small style="color: #64748b; font-size: 0.85rem;">Shown in hero section and Program Information</small>
                        @error('duration')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-group">
                        <label for="price">Price per Year (RM) *</label>
                        <input type="number" id="price" name="price" value="{{ old('price') }}" min="0" step="0.01" placeholder="e.g., 20000" required>
                        <small style="color: #64748b; font-size: 0.85rem;">Shown on program cards and Program Fees section</small>
                        @error('price')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="admin-form-group">
                        <label for="certification">Certification *</label>
                        <input type="text" id="certification" name="certification" value="{{ old('certification') }}" placeholder="e.g., Professional Certification, Industry Certificate" required>
                        <small style="color: #64748b; font-size: 0.85rem;">Shown in Program Information section</small>
                        @error('certification')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-group">
                        <label for="start_date">Start Date *</label>
                        <input type="date" id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                        <small style="color: #64748b; font-size: 0.85rem;">Shown in Program Information section</small>
                        @error('start_date')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="admin-form-group">
                        <label for="end_date">End Date *</label>
                        <input type="date" id="end_date" name="end_date" value="{{ old('end_date') }}" required>
                        <small style="color: #64748b; font-size: 0.85rem;">Program completion date (not displayed on details page)</small>
                        @error('end_date')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="admin-form-row">
                    <div class="admin-form-group">
                        <label for="instructor">Lead Instructor Name *</label>
                        <input type="text" id="instructor" name="instructor" value="{{ old('instructor') }}" placeholder="e.g., Dr. Sarah Johnson" required>
                        <small style="color: #64748b; font-size: 0.85rem;">Shown in Lead Instructor section on program details page</small>
                        @error('instructor')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="admin-form-group">
                        <label for="instructor_company">Instructor Company/Organization *</label>
                        <input type="text" id="instructor_company" name="instructor_company" value="{{ old('instructor_company') }}" placeholder="e.g., Harvard Business School" required>
                        <small style="color: #64748b; font-size: 0.85rem;">Shown in Lead Instructor section</small>
                        @error('instructor_company')
                            <div class="admin-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="admin-form-group">
                    <label for="content">Program Overview Content *</label>
                    <textarea id="content" name="content" placeholder="Enter detailed program description that will appear in the 'Program Overview' section on the program details page" required>{{ old('content') }}</textarea>
                    <small style="color: #64748b; font-size: 0.85rem;">This content appears in the "Program Overview" section on the program details page</small>
                    @error('content')
                        <div class="admin-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="admin-form-group">
                    <label for="learning_outcomes">What You'll Learn (Learning Outcomes) *</label>
                    <textarea id="learning_outcomes" name="learning_outcomes" style="min-height: 150px;" placeholder="Enter one learning outcome per line. For example:&#10;Master core principles and methodologies&#10;Develop practical skills for real-world application&#10;Gain industry-recognized certification&#10;Build professional network and connections" required>{{ old('learning_outcomes') }}</textarea>
                    <small style="color: #64748b; font-size: 0.85rem;">Enter each learning outcome on a new line. These will appear as bullet points in the "What You'll Learn" section on the program details page</small>
                    @error('learning_outcomes')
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

