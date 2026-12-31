<style>
#navbar-main .navbar-nav .suman-nav-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-weight: 500;
    font-size: 0.84rem;
    line-height: 1.2;
    padding: 0.45rem 0.85rem;
    border-radius: 0.375rem;
    text-decoration: none;
    white-space: nowrap;
    transition: background-color 0.14s ease, border-color 0.14s ease, color 0.14s ease;
}
#navbar-main .navbar-nav .suman-nav-btn-secondary {
    background-color: #ffffff;
    color: #1f2937;
    border: 1px solid #d1d5db;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}
#navbar-main .navbar-nav .suman-nav-btn-secondary:hover {
    background-color: #f9fafb;
    border-color: #9ca3af;
    color: #111827;
}
#navbar-main .navbar-nav .suman-nav-btn-primary {
    background-color: #0f172a;
    color: #ffffff;
    border: 1px solid #0f172a;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06);
}
#navbar-main .navbar-nav .suman-nav-btn-primary:hover {
    background-color: #1e293b;
    border-color: #1e293b;
    color: #ffffff;
}
body.dark #navbar-main .navbar-nav .suman-nav-btn-secondary,
html[data-scheme="dark"] #navbar-main .navbar-nav .suman-nav-btn-secondary {
    background-color: #1e293b;
    color: #e2e8f0;
    border-color: #334155;
}
body.dark #navbar-main .navbar-nav .suman-nav-btn-secondary:hover,
html[data-scheme="dark"] #navbar-main .navbar-nav .suman-nav-btn-secondary:hover {
    background-color: #334155;
    border-color: #475569;
    color: #ffffff;
}
body.dark #navbar-main .navbar-nav .suman-nav-btn-primary,
html[data-scheme="dark"] #navbar-main .navbar-nav .suman-nav-btn-primary {
    background-color: #f8fafc;
    color: #0f172a;
    border-color: #f8fafc;
}
body.dark #navbar-main .navbar-nav .suman-nav-btn-primary:hover,
html[data-scheme="dark"] #navbar-main .navbar-nav .suman-nav-btn-primary:hover {
    background-color: #e2e8f0;
    border-color: #e2e8f0;
    color: #0f172a;
}
#navbar-main .navbar-nav .suman-avatar-link {
    padding: 0.2rem !important;
    border-radius: 999px !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
#navbar-main .navbar-nav .suman-avatar-link:hover {
    background-color: transparent !important;
}
#navbar-main .navbar-nav .avatar {
    width: 38px;
    height: 38px;
    padding: 0;
    margin: 0;
    overflow: hidden;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50% !important;
    border: none;
    box-shadow: none;
    background-color: transparent;
    box-sizing: border-box;
    transition: transform 0.15s ease;
}
#navbar-main .navbar-nav .avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
    border-radius: 50%;
}
#navbar-main .navbar-nav .suman-avatar-link:hover .avatar {
    transform: scale(1.04);
}
@media (min-width: 992px) {
    #navbar-main .navbar-nav .nav-item.dropdown[data-toggle="hover"]:hover > .dropdown-menu {
        display: block;
        opacity: 1;
        visibility: visible;
        margin-top: 0;
    }
}
#navbar-main .suman-user-dropdown {
    width: auto !important;
    min-width: 270px !important;
    max-width: 320px !important;
    padding: 0.65rem !important;
    border-radius: 0.85rem !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.14) !important;
    background: #ffffff;
}
#navbar-main .suman-user-dropdown-header {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    padding: 0.35rem 0.45rem;
}
#navbar-main .suman-user-dropdown-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
}
#navbar-main .suman-user-dropdown-meta {
    min-width: 0;
}
#navbar-main .suman-user-dropdown-name {
    font-size: 0.875rem;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.25;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
#navbar-main .suman-user-dropdown-email {
    font-size: 0.775rem;
    color: #64748b;
    line-height: 1.25;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
#navbar-main .suman-user-dropdown-item {
    display: flex !important;
    align-items: center;
    gap: 0.6rem;
    padding: 0.52rem 0.65rem !important;
    border-radius: 0.5rem !important;
    font-size: 0.875rem;
    font-weight: 500;
    color: #334155;
    transition: background-color 0.15s ease, color 0.15s ease;
}
#navbar-main .suman-user-dropdown-item svg {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
    opacity: 0.8;
}
#navbar-main .suman-user-dropdown-item:hover {
    background-color: #f1f5f9 !important;
    color: #0f172a !important;
}
#navbar-main .suman-user-dropdown-logout:hover {
    background-color: rgba(239, 68, 68, 0.08) !important;
    color: #dc2626 !important;
}
body.dark #navbar-main .suman-user-dropdown,
html[data-scheme="dark"] #navbar-main .suman-user-dropdown {
    background: #0f172a !important;
    border-color: rgba(148, 163, 184, 0.18) !important;
    box-shadow: 0 18px 40px rgba(0, 0, 0, 0.45) !important;
}
body.dark #navbar-main .suman-user-dropdown-name,
html[data-scheme="dark"] #navbar-main .suman-user-dropdown-name {
    color: #f8fafc;
}
body.dark #navbar-main .suman-user-dropdown-email,
html[data-scheme="dark"] #navbar-main .suman-user-dropdown-email {
    color: #94a3b8;
}
body.dark #navbar-main .suman-user-dropdown-item,
html[data-scheme="dark"] #navbar-main .suman-user-dropdown-item {
    color: #cbd5e1;
}
body.dark #navbar-main .suman-user-dropdown-item:hover,
html[data-scheme="dark"] #navbar-main .suman-user-dropdown-item:hover {
    background-color: rgba(148, 163, 184, 0.12) !important;
    color: #ffffff !important;
}
body.dark #navbar-main .suman-user-dropdown-logout:hover,
html[data-scheme="dark"] #navbar-main .suman-user-dropdown-logout:hover {
    background-color: rgba(239, 68, 68, 0.16) !important;
    color: #f87171 !important;
}
</style>
