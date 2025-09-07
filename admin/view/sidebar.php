<style>
    /* Sidebar Menu */
    .sidebar {
        width: 190px;
        height: 100%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding-top: 20px;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        display: flex;
        font-family: 'Segoe UI', sans-serif;
        flex-direction: column;
        position: fixed;
    }

    /* Logo */
    .logo {
        text-align: center;
        padding: 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        margin-bottom: 20px;
    }

    .logo h2 {
        font-size: 24px;
        font-weight: 300;
        color: #fff;
        margin: 0;
    }

    /* Menu Items */
    .menu-item {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        color: #fff;
        text-decoration: none;
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
        font-size: 16px;
        white-space: nowrap;
        gap: 12px;
    }

    .menu-item:hover {
        background-color: rgba(255, 255, 255, 0.1);
        border-left-color: #fff;
    }

    .menu-item.active {
        background-color: rgba(255, 255, 255, 0.2);
        border-left-color: #fff;
        font-weight: bold;
    }

    .menu-item .icon {
        font-size: 18px;
        line-height: 1;
        width: 24px;
        text-align: center;
        text-shadow: 0 0 8px rgba(255, 255, 255, 0.6);
    }

    .menu-item:hover .icon {
        text-shadow:
            0 0 15px rgba(255, 255, 255, 0.9),
            0 0 25px rgba(255, 255, 255, 0.7),
            0 0 35px rgba(255, 255, 255, 0.5);
        filter: drop-shadow(0 0 8px rgba(255, 255, 255, 0.8));
    }
</style>

<div class="sidebar">
    <div class="logo">
        <h2>Admin Panel</h2>
    </div>
    <a href="?page=category" class="menu-item"><span class="icon">📊</span> Danh mục</a>
    <a href="?page=product" class="menu-item"><span class="icon">📦</span> Sản phẩm</a>
    <a href="?page=customer" class="menu-item"><span class="icon">👤</span> Khách hàng</a>
    <a href="?page=satistics" class="menu-item"><span class="icon">📈</span> Thống kê</a>
    <a href="?page=order" class="menu-item"><span class="icon">🛒</span> Đơn hàng</a>
    <a href="?page=settings" class="menu-item"><span class="icon">⚙️</span> Cài đặt</a>
    <a href="?page=logout" class="menu-item"><span class="icon">🚪</span> Đăng xuất</a>
</div>