<style>
.top-header .breadcrumb-nav {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0;
    font-size: 0.84rem;
    font-weight: 600;
    color: #374151;
    letter-spacing: 0.01em;
}

.top-header .breadcrumb-nav i {
    color: #1a3d1f;
    font-size: 0.9rem;
}

.main-content > .dash-header,
.main-content > .page-header,
.main-content > .beneficiaries-page > .page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 1.5rem;
    background: #fff;
    padding: 1.25rem 1.5rem;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.main-content > .dash-header h1,
.main-content > .page-header h1,
.main-content > .beneficiaries-page > .page-header h1,
.main-content .page-title h1 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2c2c2a;
    margin: 0 0 0.25rem;
}

.main-content .dash-header-content {
    flex: 1;
    min-width: 0;
}

.main-content .page-description,
.main-content > .dash-header p:not(.dash-kicker):not(.sub) {
    color: #666;
    font-size: 0.9rem;
    margin: 0.25rem 0 0;
    line-height: 1.4;
}

.main-content .dash-header-actions,
.main-content .page-actions {
    display: flex;
    align-items: center;
    gap: 0.625rem;
    flex-wrap: wrap;
    flex-shrink: 0;
}

@media (max-width: 768px) {
    .main-content > .dash-header,
    .main-content > .page-header,
    .main-content > .beneficiaries-page > .page-header {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>
