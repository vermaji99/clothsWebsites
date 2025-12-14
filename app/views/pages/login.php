<?php
/**
 * Login Page
 * Note: This file is rendered through View::render() which handles the layout
 */
?>

<section class="section">
    <div class="container">
        <div class="u-flex u-items-center u-justify-center" style="min-height: 60vh;">
            <div class="card" style="max-width: 400px; width: 100%;">
                <div class="card-header">
                    <h2 class="card-title u-text-center">Login</h2>
                </div>
                
                <form id="login-form" class="card-body">
                    <input type="hidden" name="csrf_token" value="<?php echo Session::get('csrf_token'); ?>">
                    
                    <div class="form-group">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-block">Login</button>
                    </div>
                    
                    <div class="u-text-center u-mt-md">
                        <p class="u-text-muted">Don't have an account? <a href="/pages/signup.php">Sign up</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

