<?= $this->extend('layout/auth') ?>
<?= $this->section('content') ?>
<div class="login-box bg-white box-shadow border-radius-10">
    <div class="login-title">
        <h2 class="text-center text-primary">Daftar Akun</h2>
    </div>
    <form action="/register" method="post" id="registerForm">
        <?= csrf_field() ?>
        <div class="select-role mb-3">
            <div class="btn-group btn-group-toggle" data-toggle="buttons">
                <label class="btn <?= old('user_type') === 'corporate' ? '' : 'active' ?>">
                    <input type="radio" name="user_type" value="individual" id="typeIndividual" <?= old('user_type') === 'corporate' ? '' : 'checked' ?>>
                    <div class="icon"><img src="/assets/vendors/images/person.svg" class="svg" alt=""></div>
                    <span>Individu</span>
                </label>
                <label class="btn <?= old('user_type') === 'corporate' ? 'active' : '' ?>">
                    <input type="radio" name="user_type" value="corporate" id="typeCorporate" <?= old('user_type') === 'corporate' ? 'checked' : '' ?>>
                    <div class="icon"><img src="/assets/vendors/images/briefcase.svg" class="svg" alt=""></div>
                    <span>Perusahaan</span>
                </label>
            </div>
        </div>
        <div class="form-row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="full_name" class="form-control" value="<?= old('full_name') ?>" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required>
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" minlength="6" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label>No. Telepon</label>
                    <input type="text" name="phone" class="form-control" value="<?= old('phone') ?>">
                </div>
            </div>
        </div>
        <div id="individualFields">
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="address" class="form-control" rows="2"><?= old('address') ?></textarea>
            </div>
            <div class="form-row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Kota</label>
                        <input type="text" name="city" class="form-control" value="<?= old('city') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Kode Pos</label>
                        <input type="text" name="postal_code" class="form-control" value="<?= old('postal_code') ?>">
                    </div>
                </div>
            </div>
        </div>
        <div id="corporateFields" style="display:none;">
            <div class="form-row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nama Perusahaan</label>
                        <input type="text" name="company_name" class="form-control" value="<?= old('company_name') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>NPWP</label>
                        <input type="text" name="tax_id" class="form-control" value="<?= old('tax_id') ?>">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Alamat Perusahaan</label>
                <textarea name="company_address" class="form-control" rows="2"><?= old('company_address') ?></textarea>
            </div>
            <div class="form-row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Kota</label>
                        <input type="text" name="city" class="form-control" value="<?= old('city') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Kode Pos</label>
                        <input type="text" name="postal_code" class="form-control" value="<?= old('postal_code') ?>">
                    </div>
                </div>
            </div>
            <h5 class="mt-3">Kontak PIC</h5>
            <div class="form-row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nama PIC</label>
                        <input type="text" name="pic_name" class="form-control" value="<?= old('pic_name') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Telepon PIC</label>
                        <input type="text" name="pic_phone" class="form-control" value="<?= old('pic_phone') ?>">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Email PIC</label>
                <input type="email" name="pic_email" class="form-control" value="<?= old('pic_email') ?>">
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <button type="submit" class="btn btn-primary btn-lg btn-block">Daftar</button>
            </div>
        </div>
        <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="/login">Login di sini</a></p>
    </form>
</div>

<?= $this->section('pageScripts') ?>
<script>
$(document).ready(function() {
    function toggleFields() {
        if ($('#typeCorporate').is(':checked')) {
            $('#individualFields').hide();
            $('#corporateFields').show();
        } else {
            $('#individualFields').show();
            $('#corporateFields').hide();
        }
    }
    $('input[name="user_type"]').on('change', toggleFields);
    toggleFields();
});
</script>
<?= $this->endSection() ?>
<?= $this->endSection() ?>
