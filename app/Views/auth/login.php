<?= $this->extend('layout/auth') ?>
<?= $this->section('content') ?>
<div class="login-box bg-white box-shadow border-radius-10">
    <div class="login-title">
        <h2 class="text-center text-primary">Login</h2>
    </div>
    <form action="/login" method="post">
        <?= csrf_field() ?>
        <div class="input-group custom">
            <input type="email" name="email" class="form-control form-control-lg" placeholder="Email" value="<?= old('email') ?>" required>
            <div class="input-group-append custom">
                <span class="input-group-text"><i class="icon-copy dw dw-user1"></i></span>
            </div>
        </div>
        <div class="input-group custom">
            <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" required>
            <div class="input-group-append custom">
                <span class="input-group-text"><i class="dw dw-padlock1"></i></span>
            </div>
        </div>
        <div class="row pb-30">
            <div class="col-6">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="remember">
                    <label class="custom-control-label" for="remember">Remember</label>
                </div>
            </div>
            <div class="col-6 text-right">
                <div class="forgot-password"><a href="#">Forgot Password</a></div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="input-group mb-0">
                    <button type="submit" class="btn btn-primary btn-lg btn-block">Sign In</button>
                </div>
                <div class="font-16 weight-600 pt-10 pb-10 text-center" data-color="#707373">OR</div>
                <div class="input-group mb-0">
                    <a class="btn btn-outline-primary btn-lg btn-block" href="/register">Register To Create Account</a>
                </div>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
