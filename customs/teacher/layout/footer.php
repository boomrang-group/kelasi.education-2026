<footer class="footer-wrap-layout1">
    <div class="copyright">
        © Copyrights <a href="https://boomrang-group.com/">BoomRang Group</a> <?= date('Y') ?>. All rights reserved. Designed by <a href="https://boomrang-group.com/">Site officiel</a>
    </div>
</footer>

<!-- ============== Studio IA FAB (flottant) ============== -->
<a href="https://studio.boomrang-group.com/" target="_blank" rel="noopener noreferrer" class="ia-fab" title="Accéder à Studio IA">
    <i class="fas fa-robot"></i>
    <span class="ia-badge">IA</span>
</a>

<style>
.ia-fab {
    position: fixed;
    right: 18px;
    bottom: 24px;
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: linear-gradient(135deg, #06b6d4 0%, #3b82f6 50%, #9333ea 100%);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 22px rgba(147, 51, 234, .35);
    z-index: 1055;
    text-decoration: none;
    transition: transform 0.2s ease, filter 0.2s ease;
}

.ia-fab:hover {
    color: #fff;
    text-decoration: none;
    transform: translateY(-3px);
    filter: brightness(1.08);
}

.ia-fab i {
    font-size: 21px;
}

.ia-badge {
    position: absolute;
    top: -6px;
    right: -6px;
    background: #10b981;
    color: #fff;
    font-weight: 700;
    font-size: .68rem;
    min-width: 22px;
    height: 22px;
    line-height: 22px;
    border-radius: 999px;
    text-align: center;
    padding: 0 6px;
    box-shadow: 0 0 0 2px #fff;
}
</style>