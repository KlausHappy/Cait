<!-- profile.php -->
<section class="py-5">
  <div class="container">
    <div class="row">
      <div class="col-md-6 mx-auto">
        <div class="card">
          <div class="card-body">
            <h3>My Profile</h3>
            <form method="POST" action="update_profile.php">
              <input type="hidden" name="userid" value="<?php echo $userid; ?>">
              
              <div class="mb-3">
                <label>Username</label>
                <input type="text" class="form-control" name="username" value="<?php echo $username; ?>">
              </div>
              
              <div class="mb-3">
                <label>Email</label>
                <input type="email" class="form-control" name="email" value="<?php echo $useremail; ?>">
              </div>
              
              <div class="mb-3">
                <label>New Password (leave blank to keep current)</label>
                <input type="password" class="form-control" name="new_password">
              </div>
              
              <button type="submit" class="btn btn-primary">Update Profile</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
