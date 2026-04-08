<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<div class="profile">
    <img src="uploads/<?php echo isset($_SESSION['profile_pic']) ? $_SESSION['profile_pic'] : 'avatar.webp'; ?>" width="60"  height="60"   style="border-radius:50%; object-fit:cover;">

    <h3>
        <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'User'; ?>
    </h3>
</div>