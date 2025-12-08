<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Programs - Admin Panel</title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('assets/OLYMPIA_EDU_2.png')); ?>">
    <link rel="shortcut icon" type="image/png" href="<?php echo e(asset('assets/OLYMPIA_EDU_2.png')); ?>">
    <link rel="apple-touch-icon" href="<?php echo e(asset('assets/OLYMPIA_EDU_2.png')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/home.css')); ?>">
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
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .admin-page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .admin-page-header h2 {
            color: #0f172a;
            font-size: 2rem;
            font-weight: 700;
        }

        .admin-programs-table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            position: relative;
        }

        .admin-programs-table::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 30px;
            background: linear-gradient(to left, rgba(255, 255, 255, 1), rgba(255, 255, 255, 0));
            pointer-events: none;
            z-index: 1;
            display: none;
        }

        @media (max-width: 768px) {
            .admin-programs-table::after {
                display: block;
            }
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table thead {
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
        }

        .admin-table th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #334155;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .admin-table td {
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
            color: #475569;
            font-size: 0.95rem;
        }

        .admin-table tbody tr:hover {
            background: #f8fafc;
        }

        .admin-table tbody tr:last-child td {
            border-bottom: none;
        }

        .program-title {
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 0.25rem;
        }

        .program-meta {
            font-size: 0.85rem;
            color: #64748b;
        }

        .program-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-executive {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-mqa {
            background: #dcfce7;
            color: #166534;
        }

        .badge-certified {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-acca {
            background: #e0e7ff;
            color: #3730a3;
        }

        .badge-hardcoded {
            background: #f3f4f6;
            color: #6b7280;
            font-size: 0.7rem;
        }

        .program-price {
            font-weight: 600;
            color: #0f172a;
        }

        .admin-table-actions {
            display: flex;
            gap: 0.5rem;
        }

        .admin-btn-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.85rem;
            border-radius: 4px;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .admin-btn-view {
            background: #3b82f6;
            color: white;
        }

        .admin-btn-view:hover {
            background: #2563eb;
        }

        .admin-btn-delete {
            background: #ef4444;
            color: white;
        }

        .admin-btn-delete:hover {
            background: #dc2626;
        }

        .admin-btn-delete:disabled {
            background: #cbd5e1;
            color: #94a3b8;
            cursor: not-allowed;
        }

        .admin-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .admin-stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .admin-stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.5rem;
        }

        .admin-stat-label {
            color: #64748b;
            font-size: 0.9rem;
        }

        .admin-alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }

        .admin-alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .admin-alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        @media (max-width: 768px) {
            .admin-header-content {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .admin-container {
                padding: 1rem;
            }

            .admin-page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .admin-stats {
                grid-template-columns: repeat(3, 1fr);
                gap: 0.5rem;
            }

            .admin-stat-card {
                padding: 1rem 0.75rem;
            }

            .admin-stat-value {
                font-size: 1.5rem;
            }

            .admin-stat-label {
                font-size: 0.75rem;
            }

            .admin-programs-table {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: thin;
                scrollbar-color: #cbd5e1 #f1f5f9;
                position: relative;
            }

            .admin-programs-table::-webkit-scrollbar {
                height: 8px;
            }

            .admin-programs-table::-webkit-scrollbar-track {
                background: #f1f5f9;
                border-radius: 4px;
            }

            .admin-programs-table::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 4px;
            }

            .admin-programs-table::-webkit-scrollbar-thumb:hover {
                background: #94a3b8;
            }

            .admin-table {
                font-size: 0.85rem;
                min-width: 800px;
            }

            .admin-programs-table::before {
                content: '← Swipe to see more →';
                position: absolute;
                top: -30px;
                left: 50%;
                transform: translateX(-50%);
                background: #3b82f6;
                color: white;
                padding: 0.25rem 0.75rem;
                border-radius: 4px;
                font-size: 0.75rem;
                font-weight: 600;
                white-space: nowrap;
                z-index: 2;
                animation: pulse 2s infinite;
            }

            @keyframes pulse {
                0%, 100% {
                    opacity: 1;
                }
                50% {
                    opacity: 0.7;
                }
            }

            .admin-table th,
            .admin-table td {
                padding: 0.75rem 0.5rem;
            }

            .admin-table-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <div class="admin-header-content">
            <h1>Programs Management</h1>
            <div class="admin-header-actions">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="admin-btn admin-btn-secondary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                    </svg>
                    Back to Dashboard
                </a>
                <a href="<?php echo e(route('home')); ?>" class="admin-btn admin-btn-secondary">Back to Site</a>
            </div>
        </div>
    </div>

    <div class="admin-container">
        <?php if(session('success')): ?>
            <div class="admin-alert admin-alert-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="admin-alert admin-alert-error">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <div class="admin-page-header">
            <h2>All Programs</h2>
            <a href="<?php echo e(route('admin.programs.create')); ?>" class="admin-btn admin-btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Add New Program
            </a>
        </div>

        <div class="admin-stats">
            <div class="admin-stat-card">
                <div class="admin-stat-value"><?php echo e($programs->count()); ?></div>
                <div class="admin-stat-label">Total Programs</div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-value"><?php echo e($programs->where('is_hardcoded', true)->count()); ?></div>
                <div class="admin-stat-label">Hardcoded Programs</div>
            </div>
            <div class="admin-stat-card">
                <div class="admin-stat-value"><?php echo e($programs->where('is_hardcoded', false)->count()); ?></div>
                <div class="admin-stat-label">User-Added Programs</div>
            </div>
        </div>

        <div class="admin-programs-table">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Program</th>
                        <th>Category</th>
                        <th>Type</th>
                        <th>Level</th>
                        <th>Duration</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $program): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <div class="program-title"><?php echo e($program->title); ?></div>
                            <div class="program-meta"><?php echo e(Str::limit($program->description, 60)); ?></div>
                        </td>
                        <td><?php echo e($program->category); ?></td>
                        <td>
                            <span class="program-badge badge-<?php echo e(strtolower($program->type)); ?>">
                                <?php echo e($program->type); ?>

                            </span>
                        </td>
                        <td><?php echo e($program->level); ?></td>
                        <td><?php echo e($program->duration); ?></td>
                        <td class="program-price">RM <?php echo e(number_format($program->price)); ?></td>
                        <td>
                            <?php if($program->is_hardcoded): ?>
                                <span class="program-badge badge-hardcoded">Hardcoded</span>
                            <?php else: ?>
                                <span class="program-badge" style="background: #dbeafe; color: #1e40af;">User Added</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="admin-table-actions">
                                <a href="<?php echo e(route('programs.show', $program->slug)); ?>" target="_blank" class="admin-btn-sm admin-btn-view">View</a>
                                <?php if(!$program->is_hardcoded): ?>
                                    <form method="POST" action="<?php echo e(route('admin.programs.destroy', $program->slug)); ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this program?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="admin-btn-sm admin-btn-delete">Delete</button>
                                    </form>
                                <?php else: ?>
                                    <button class="admin-btn-sm admin-btn-delete" disabled title="Hardcoded programs cannot be deleted">Delete</button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

<?php /**PATH C:\xampp\htdocs\ASAF\resources\views/admin/programs/index.blade.php ENDPATH**/ ?>