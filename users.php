<?php
include('header.php');

// Admin only access
if($_SESSION['role'] !== 'admin'){
    header("Location: dashboard.php");
    exit();
}

$stmt = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<div class="paper">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="margin: 0; color: var(--primary); font-weight: 500;">Manage System Users</h2>
    </div>

    <!-- Add User Form -->
    <div class="paper" style="background: #fafafa; margin-bottom: 30px;">
        <h3 style="margin-top: 0; font-weight: 500;">Add New User</h3>
        <form action="adduser.php" method="POST" style="display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end;">
            <div class="md-input-group" style="margin-bottom: 0; flex: 1; min-width: 200px;">
                <label>Username</label>
                <input type="text" name="username" class="md-input" required>
            </div>
            <div class="md-input-group" style="margin-bottom: 0; flex: 1; min-width: 200px;">
                <label>Password</label>
                <input type="password" name="password" class="md-input" required>
            </div>
            <div class="md-input-group" style="margin-bottom: 0; flex: 1; min-width: 150px;">
                <label>Role</label>
                <select name="role" class="md-input" required>
                    <option value="normal">Normal User</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>
            <button type="submit" name="add_user" class="md-btn md-btn-primary" style="height: 42px;">
                <span class="material-icons">person_add</span> Add User
            </button>
        </form>
    </div>

    <table class="md-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Role</th>
                <th style="text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($user = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td style="font-weight: 500;"><?php echo htmlspecialchars($user['username']); ?></td>
                <td>
                    <span style="padding: 4px 8px; border-radius: 12px; font-size: 0.75rem; font-weight: 500; background: <?php echo ($user['role'] === 'admin') ? 'rgba(25, 118, 210, 0.1)' : 'rgba(0, 0, 0, 0.05)'; ?>; color: <?php echo ($user['role'] === 'admin') ? 'var(--primary)' : 'var(--text-secondary)'; ?>;">
                        <?php echo ucfirst($user['role']); ?>
                    </span>
                </td>
                <td style="text-align: right;">
                    <!-- Simple Role Toggle -->
                    <form action="updateuser.php" method="POST" style="display: inline;">
                        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                        <input type="hidden" name="new_role" value="<?php echo ($user['role'] === 'admin') ? 'normal' : 'admin'; ?>">
                        <button type="submit" class="md-btn md-btn-text" style="padding: 4px 8px; font-size: 0.8rem;">
                            Change to <?php echo ($user['role'] === 'admin') ? 'Normal' : 'Admin'; ?>
                        </button>
                    </form>
                    
                    <?php if($user['username'] !== $_SESSION['username']): ?>
                    <a href="deleteuser.php?id=<?php echo $user['id']; ?>" class="md-btn md-btn-error" style="padding: 4px 8px; font-size: 0.8rem;" onclick="return confirm('Delete this user?');">
                        <span class="material-icons" style="font-size: 16px;">delete</span>
                    </a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include('footer.php'); ?>
