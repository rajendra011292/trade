
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Dashboard</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-success">
                    Welcome to your dashboard, <?= htmlspecialchars($_SESSION['username']) ?>!
                </div>
                <p>You are now logged in.</p>
                <a href="/logout" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </div>
</div>

