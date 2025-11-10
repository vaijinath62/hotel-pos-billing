<!-- login_view.php -->
<html lang="en">
<head>
    <title>Hotel</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" href="<?php echo base_url('assets/images/favicon.ico');?>" type="image/x-icon">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css');?>">
    <style>
        .gmd-4 {
            box-shadow: 0 14px 28px rgba(0, 0, 0, 0.25), 0 10px 10px rgba(0, 0, 0, 0.22);
        }
        .elegantshd {
            color: #131313;
            letter-spacing: .15em;
            text-shadow: 1px -1px 0 #767676, -1px 2px 1px #737272, -2px 4px 1px #767474, -3px 6px 1px #787777;
        }
    </style>
</head>
<body>
<div class="auth-wrapper" style="justify-content: left;">
    <div class="auth-content text-center ml-5">
        <h1 class="elegantshd" style="color:white">Hotel Name</h1>
        <div class="card borderless gmd-4" style="border-radius:0px;">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="card-body">
                        <h4 class="mb-3 f-w-400">Log In</h4>
                        <hr>
                        <?php if($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger">
                                <?= html_escape($this->session->flashdata('error')); ?>
                            </div>
                        <?php endif; ?>
                        <?php echo form_open('index.php/login/submit_login', array('method' => 'post')); ?>
                            <div class="form-group mb-3">
                                <input type="text" class="form-control" name="mobile" placeholder="Mobile Number" required>
                            </div>
                            <div class="form-group mb-4">
                                <input type="password" class="form-control" name="password" placeholder="Password" required>
                            </div>
                            <button type="submit" class="btn btn-block btn-primary mb-4">Log In</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo base_url('assets/js/vendor-all.min.js');?>"></script>
<script src="<?php echo base_url('assets/js/plugins/bootstrap.min.js');?>"></script>
<script src="<?php echo base_url('assets/js/pcoded.min.js');?>"></script>
</body>
</html>
