<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Admin Panel</title>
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
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .admin-login-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 3rem;
            max-width: 450px;
            width: 100%;
        }

        .admin-login-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .admin-login-header h1 {
            color: #0f172a;
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .admin-login-header p {
            color: #64748b;
            font-size: 0.95rem;
        }

        .admin-logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            display: block;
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

        .admin-form-group input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        .admin-form-group input:focus {
            outline: none;
            border-color: #3b82f6;
            background: white;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .admin-form-group input::placeholder {
            color: #94a3b8;
        }

        .admin-submit-btn {
            width: 100%;
            padding: 0.875rem;
            background: #0f172a;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
        }

        .admin-submit-btn:hover {
            background: #1e3a8a;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.3);
        }

        .admin-submit-btn:active {
            transform: translateY(0);
        }

        .admin-back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #64748b;
            text-decoration: none;
            font-size: 0.9rem;
            margin-top: 1.5rem;
            transition: color 0.3s ease;
        }

        .admin-back-link:hover {
            color: #0f172a;
        }

        .admin-error-message {
            background: #fee2e2;
            color: #991b1b;
            padding: 0.875rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            border: 1px solid #fecaca;
        }

        .admin-success-message {
            background: #d1fae5;
            color: #065f46;
            padding: 0.875rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            border: 1px solid #a7f3d0;
        }

        .admin-info-box {
            background: #eff6ff;
            color: #1e40af;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            border: 1px solid #bfdbfe;
        }

        .admin-info-box strong {
            display: block;
            margin-bottom: 0.5rem;
        }

        @media (max-width: 768px) {
            .admin-login-container {
                padding: 2rem 1.5rem;
            }

            .admin-login-header h1 {
                font-size: 1.75rem;
            }
        }
    </style>
</head>
<body>
    <div class="admin-login-container">
        <div class="admin-login-header">
            <img src="<?php echo e(asset('assets/OLYMPIA_EDU_2.png')); ?>" alt="ASAF Logo" class="admin-logo">
            <h1>Forgot Password</h1>
            <p>Reset your admin password</p>
        </div>

        <?php if(session('error')): ?>
            <div class="admin-error-message">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('success')): ?>
            <div class="admin-success-message">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(!session('success')): ?>
            <div class="admin-info-box">
                <strong>Note:</strong>
                Enter your admin email address to receive the password reset information.
            </div>

            <form method="POST" action="<?php echo e(route('admin.forgot-password.submit')); ?>">
                <?php echo csrf_field(); ?>
                <div class="admin-form-group">
                    <label for="email">Email Address</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="Enter your email address" 
                        required 
                        autofocus
                        value="<?php echo e(old('email')); ?>"
                    >
                </div>

                <button type="submit" class="admin-submit-btn">
                    Reset Password
                </button>
            </form>
        <?php else: ?>
            <div class="admin-info-box">
                <strong>Your Admin Credentials:</strong>
                <div style="margin-top: 0.75rem;">
                    <p><strong>Email:</strong> <?php echo e(config('admin.email')); ?></p>
                    <p><strong>New Password:</strong> <?php echo e(config('admin.reset_password')); ?></p>
                </div>
            </div>
        <?php endif; ?>

        <a href="<?php echo e(route('admin.login')); ?>" class="admin-back-link">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Back to Login
        </a>
    </div>
</body>
</html>

<?php /**PATH C:\xampp\htdocs\ASAF\resources\views/admin/forgot-password.blade.php ENDPATH**/ ?>