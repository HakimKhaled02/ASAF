<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ASAF</title>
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

        .admin-welcome {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .admin-welcome h2 {
            color: #0f172a;
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
        }

        .admin-welcome p {
            color: #64748b;
            font-size: 1rem;
        }

        .admin-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .admin-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .admin-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .admin-card h3 {
            color: #0f172a;
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
        }

        .admin-card p {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 1rem;
        }

        .admin-card-icon {
            width: 48px;
            height: 48px;
            background: #f1f5f9;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .admin-card-icon svg {
            width: 24px;
            height: 24px;
            color: #3b82f6;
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

            .admin-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <div class="admin-header-content">
            <h1>Admin Dashboard</h1>
            <div class="admin-header-actions">
                <a href="<?php echo e(route('home')); ?>" class="admin-btn admin-btn-secondary">Back to Site</a>
                <form method="POST" action="<?php echo e(route('admin.logout')); ?>" style="display: inline;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="admin-btn admin-btn-secondary">Logout</button>
                </form>
            </div>
        </div>
    </div>

    <div class="admin-container">
        <?php if(session('success')): ?>
            <div class="admin-welcome" style="background: #dcfce7; border: 1px solid #86efac;">
                <p style="color: #166534;"><?php echo e(session('success')); ?></p>
            </div>
        <?php endif; ?>

        <div class="admin-welcome">
            <h2>Welcome to Admin Panel</h2>
            <p>Manage your academic programs and courses from here.</p>
        </div>

        <div class="admin-grid" style="grid-template-columns: 1fr; max-width: 500px;">
            <a href="<?php echo e(route('admin.programs.index')); ?>" class="admin-card" style="text-decoration: none; cursor: pointer;">
                <div class="admin-card-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                        <path d="M2 17l10 5 10-5M2 12l10 5 10-5"/>
                    </svg>
                </div>
                <h3>Programs</h3>
                <p>Manage academic programs and courses</p>
            </a>
        </div>
    </div>
</body>
</html>

<?php /**PATH C:\xampp\htdocs\new folder\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>