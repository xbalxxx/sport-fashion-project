<style>
    .admin-footer {
        margin-top: 40px;
        padding: 20px 5px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid rgba(255, 255, 255, .08);
        color: #64748b;
        font-size: 14px;
    }
    .admin-footer strong {
        color: #e2e8f0;
        font-size: 16px;
    }
    .admin-footer small {
        color: #64748b;
    }
    .footer-tech {
        display: flex;
        gap: 25px;
        align-items: center;
    }
    .footer-tech span {
        color: #94a3b8;
        transition: .3s;
    }
    .footer-tech span:hover {
        color: #ffffff;
    }
    .footer-tech i {
        font-size: 16px;
    }
    @media(max-width:768px) {
        .admin-footer {
            flex-direction: column;
            text-align: center;
            gap: 15px;
        }
        .footer-tech {
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
        }
    }
</style>
<footer class="admin-footer">
    <div>
        <strong>
            <i class="fas fa-store me-2"></i>
            SportFashionPro
        </strong>
        <br>
        <small>
            © <?= date('Y'); ?> SportFashionPro. All Rights Reserved.
        </small>
    </div>
    <div class="footer-tech">
        <span>
            <i class="fab fa-php me-1"></i>
            PHP
        </span>
        <span>
            <i class="fab fa-bootstrap me-1"></i>
            Bootstrap
        </span>
        <span>
            <i class="fab fa-css3-alt me-1"></i>
            CSS3
        </span>
        <span>
            <i class="fas fa-database me-1"></i>
            MySQL
        </span>
    </div>
</footer>