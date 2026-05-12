/**
 * PHP Obfuscation Studio - Frontend Application
 */

class App {
    constructor() {
        this.initElements();
        this.initEvents();
        this.initTheme();
        this.initFooterState();
        this.log("Application initialized.");
        
        // Onboarding Animation
        setTimeout(() => this.runOnboardingAnimation(), 1000);
    }

    initElements() {
        // Editors
        this.inputEditor = document.getElementById('php-input');
        this.outputDisplay = document.getElementById('php-output-display').querySelector('code');
        
        // Buttons
        this.btnObfuscate = document.getElementById('btn-obfuscate');
        this.btnCopy = document.getElementById('btn-copy');
        this.btnDownload = document.getElementById('btn-download');
        this.btnClear = document.getElementById('btn-clear');
        this.btnUpload = document.getElementById('btn-upload');
        this.themeSelect = document.getElementById('theme-select');
        this.filePicker = document.getElementById('file-picker');
        this.extremeModeBtn = document.getElementById('extreme-mode-toggle');
        this.btnDocs = document.getElementById('btn-docs');
        this.btnCloseDocs = document.getElementById('btn-close-docs');
        this.btnFooterToggle = document.getElementById('btn-footer-toggle');
        
        // Controls
        this.strengthSlider = document.getElementById('strength-slider');
        this.strengthLabel = document.getElementById('strength-value');
        this.wrapToggle = document.getElementById('opt-text-wrap');
        
        // Stats
        this.statOrigSize = document.getElementById('stat-orig-size');
        this.statNewSize = document.getElementById('stat-new-size');
        this.statStrength = document.getElementById('stat-strength');
        this.readabilityFill = document.getElementById('readability-fill');
        
        // Containers
        this.logContainer = document.getElementById('log-container');
        this.toastContainer = document.getElementById('toast-container');
        this.inputWrapper = document.getElementById('input-editor-wrapper');
        this.docsModal = document.getElementById('docs-modal');
        this.settingsContent = document.querySelector('.settings-content');
        this.footer = document.getElementById('app-footer');
    }

    initEvents() {
        this.btnObfuscate.addEventListener('click', () => this.obfuscate());
        this.btnClear.addEventListener('click', () => {
            this.inputEditor.value = '';
            this.updateStats();
        });
        
        this.btnCopy.addEventListener('click', () => this.copyToClipboard());
        this.btnDownload.addEventListener('click', () => this.downloadOutput());
        
        this.strengthSlider.addEventListener('input', (e) => {
            const val = e.target.value;
            const labels = ['Minimum', 'Very Low', 'Low', 'Moderate', 'Balanced', 'Solid', 'Strong', 'Heavy', 'Extreme', 'Military'];
            this.strengthLabel.textContent = labels[val - 1];
        });

        this.themeSelect.addEventListener('change', (e) => this.setTheme(e.target.value));
        
        this.wrapToggle.addEventListener('change', (e) => {
            document.body.classList.toggle('wrap-text', e.target.checked);
            document.body.classList.toggle('no-wrap-text', !e.target.checked);
            this.showToast(`Text wrapping ${e.target.checked ? 'enabled' : 'disabled'}`, 'info');
        });

        // Documentation Modal Logic
        this.btnDocs.addEventListener('click', () => this.toggleModal(true));
        this.btnCloseDocs.addEventListener('click', () => this.toggleModal(false));
        this.docsModal.addEventListener('click', (e) => {
            if (e.target === this.docsModal) this.toggleModal(false);
        });

        // Footer Toggle Logic
        this.btnFooterToggle.addEventListener('click', () => this.toggleFooter());

        // Upload Button Logic
        this.btnUpload.addEventListener('click', () => {
            this.filePicker.click();
        });

        this.filePicker.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                this.handleFileUpload(file);
                this.filePicker.value = '';
            }
        });

        // Extreme Mode Logic
        this.extremeModeBtn.addEventListener('click', () => {
            this.activateExtremeMode();
        });

        // Drag and Drop
        this.inputWrapper.addEventListener('dragover', (e) => {
            e.preventDefault();
            this.inputWrapper.classList.add('dragging');
        });

        this.inputWrapper.addEventListener('dragleave', () => {
            this.inputWrapper.classList.remove('dragging');
        });

        this.inputWrapper.addEventListener('drop', (e) => {
            e.preventDefault();
            this.inputWrapper.classList.remove('dragging');
            const file = e.dataTransfer.files[0];
            if (file && file.name.endsWith('.php')) {
                this.handleFileUpload(file);
            } else {
                this.showToast('Please drop a valid .php file', 'error');
            }
        });
    }

    initFooterState() {
        const isCollapsed = localStorage.getItem('footer_collapsed') === 'true';
        if (isCollapsed) {
            this.footer.classList.add('collapsed');
        }
    }

    toggleFooter() {
        const isCollapsed = this.footer.classList.toggle('collapsed');
        localStorage.setItem('footer_collapsed', isCollapsed);
        this.log(`Footer ${isCollapsed ? 'collapsed' : 'expanded'}.`);
    }

    runOnboardingAnimation() {
        if (!this.settingsContent) return;
        
        // Only run once per session
        if (sessionStorage.getItem('onboarding_done')) return;

        this.log("Starting visual guide...");
        
        const scrollHeight = this.settingsContent.scrollHeight;
        
        // Scroll to bottom
        this.settingsContent.scrollTo({
            top: scrollHeight,
            behavior: 'smooth'
        });

        // After it reaches bottom, wait a bit and scroll back up
        setTimeout(() => {
            this.settingsContent.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
            sessionStorage.setItem('onboarding_done', 'true');
            this.log("Visual guide complete. Ready to obfuscate.");
        }, 1500);
    }

    toggleModal(active) {
        if (active) {
            this.docsModal.classList.add('active');
        } else {
            this.docsModal.classList.remove('active');
        }
    }

    activateExtremeMode() {
        this.log("Activating Extreme Mode...");
        const checkboxes = document.querySelectorAll('.settings-content input[type="checkbox"]');
        checkboxes.forEach(cb => {
            if (cb.id !== 'opt-text-wrap') cb.checked = true;
        });
        
        this.strengthSlider.value = 10;
        this.strengthLabel.textContent = 'Military';
        
        this.showToast('EXTREME MODE ACTIVATED', 'success');
    }

    async obfuscate() {
        const code = this.inputEditor.value;
        if (!code.trim()) {
            this.showToast('Please enter some code first', 'error');
            return;
        }

        this.setLoading(true);
        this.log("Sending code to obfuscation engine...");

        const config = {
            'comment_stripping': { enabled: document.getElementById('opt-comment-stripping').checked },
            'whitespace_stripping': { enabled: document.getElementById('opt-whitespace-stripping').checked },
            'variable_renaming': { enabled: document.getElementById('opt-var-renaming').checked },
            'string_encoding': { enabled: document.getElementById('opt-str-encoding').checked },
            'constant_obfuscation': { enabled: document.getElementById('opt-constant-obfuscation').checked },
            'integrity_protection': { enabled: document.getElementById('opt-integrity-protection').checked },
            'anti_debugging': { enabled: document.getElementById('opt-anti-debugging').checked },
            'junk_code': { enabled: document.getElementById('opt-junk-code').checked },
            'gzip_compression': { enabled: document.getElementById('opt-gzip-compression').checked },
            'base64_wrapper': { enabled: document.getElementById('opt-base64-wrapper').checked }
        };

        try {
            const response = await fetch('api/obfuscate.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ code, config })
            });

            const result = await response.json();

            if (result.error) {
                throw new Error(result.error);
            }

            this.outputDisplay.textContent = result.obfuscatedCode;
            this.updateStats(result.stats);
            
            // Log backend messages
            result.logs.forEach(msg => this.log(msg));
            
            this.showToast('Obfuscation complete!', 'success');
        } catch (error) {
            this.log("Error: " + error.message);
            this.showToast(error.message, 'error');
        } finally {
            this.setLoading(false);
        }
    }

    updateStats(stats) {
        if (!stats) {
            this.statOrigSize.textContent = '0 KB';
            this.statNewSize.textContent = '0 KB';
            this.statStrength.textContent = '0%';
            this.readabilityFill.style.width = '100%';
            return;
        }

        this.statOrigSize.textContent = (stats.originalSize / 1024).toFixed(2) + ' KB';
        this.statNewSize.textContent = (stats.finalSize / 1024).toFixed(2) + ' KB';
        this.statStrength.textContent = stats.strength + '%';
        
        const readability = Math.max(0, 100 - (stats.strength * 1.2));
        this.readabilityFill.style.width = readability + '%';
    }

    setLoading(loading) {
        if (loading) {
            this.btnObfuscate.disabled = true;
            this.btnObfuscate.innerHTML = '<i data-lucide="loader-2" class="animate-spin"></i> Processing...';
            lucide.createIcons();
        } else {
            this.btnObfuscate.disabled = false;
            this.btnObfuscate.innerHTML = '<i data-lucide="zap"></i> Obfuscate Now';
            lucide.createIcons();
        }
    }

    copyToClipboard() {
        const text = this.outputDisplay.textContent;
        if (!text) return;
        
        navigator.clipboard.writeText(text).then(() => {
            this.showToast('Copied to clipboard!', 'success');
        });
    }

    downloadOutput() {
        const text = this.outputDisplay.textContent;
        if (!text) return;

        const blob = new Blob([text], { type: 'text/plain' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'obfuscated_script.php';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }

    handleFileUpload(file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            this.inputEditor.value = e.target.result;
            this.log("File loaded: " + file.name);
            this.showToast("File loaded successfully", "success");
        };
        reader.readAsText(file);
    }

    log(message) {
        const entry = document.createElement('div');
        entry.className = 'log-entry';
        entry.textContent = `[${new Date().toLocaleTimeString()}] ${message}`;
        this.logContainer.prepend(entry);
    }

    showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        
        const span = document.createElement('span');
        span.textContent = message;
        
        const iconName = type === 'success' ? 'check-circle' : (type === 'error' ? 'alert-circle' : 'info');
        toast.innerHTML = `<i data-lucide="${iconName}"></i>`;
        toast.appendChild(span);
        
        this.toastContainer.appendChild(toast);
        lucide.createIcons();
        
        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    initTheme() {
        const theme = localStorage.getItem('theme') || 'dark';
        this.setTheme(theme);
        this.themeSelect.value = theme;
    }

    setTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
        this.log(`Theme changed to: ${theme}`);
    }
}

// Initialize App
document.addEventListener('DOMContentLoaded', () => {
    window.app = new App();
});
