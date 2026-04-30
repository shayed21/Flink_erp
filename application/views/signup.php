<h1>Sign Up</h1>
<?php echo validation_errors(); ?>
<?php echo form_open('signup/register'); ?>
    <p>
        <label for="company_name">Company Name</label><br>
        <input type="text" name="company_name" id="company_name" value="<?php echo set_value('company_name'); ?>">
    </p>
    <p>
        <label for="email">Email</label><br>
        <input type="text" name="email" id="email" value="<?php echo set_value('email'); ?>">
    </p>
    <p>
        <label for="password">Password</label><br>
        <input type="password" name="password" id="password">
    </p>
    <p><button type="submit">Register</button></p>
</form>