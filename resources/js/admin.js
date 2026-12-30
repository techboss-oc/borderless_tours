import Alpine from 'alpinejs';
import {
    createIcons,
    LayoutDashboard,
    Compass,
    MapPin,
    Globe,
    Stamp,
    Sparkles,
    Plane,
    Car,
    Inbox,
    Mail,
    Stethoscope,
    Newspaper,
    Folder,
    Tag,
    Image,
    Quote,
    Scale,
    BarChart3,
    Megaphone,
    Settings,
    Sliders,
    Home,
    Search,
    Users,
    ShieldCheck,
    LogOut,
    User,
    Plus,
    Pencil,
    Trash2,
    Eye,
    ExternalLink,
    Check,
    X,
    ChevronRight,
    ChevronLeft,
    ChevronDown,
    Upload,
    Download,
    Phone,
    MessageCircle,
    Calendar,
    Clock,
    TriangleAlert,
    Info,
    Lock,
    Key,
    Activity,
    History,
    Bell,
    Send,
    Bold,
    Italic,
    Heading2,
    Heading3,
    List,
    Link,
    Menu,
    Filter,
    RefreshCw,
    ArrowLeft,
    ArrowUpRight,
    Save,
    CircleCheck,
    CircleX,
    Building2,
} from 'lucide';

const icons = {
    LayoutDashboard,
    Compass,
    MapPin,
    Globe,
    Stamp,
    Sparkles,
    Plane,
    Car,
    Inbox,
    Mail,
    Stethoscope,
    Newspaper,
    Folder,
    Tag,
    Image,
    Quote,
    Scale,
    BarChart3,
    Megaphone,
    Settings,
    Sliders,
    Home,
    Search,
    Users,
    ShieldCheck,
    LogOut,
    User,
    Plus,
    Pencil,
    Trash2,
    Eye,
    ExternalLink,
    Check,
    X,
    ChevronRight,
    ChevronLeft,
    ChevronDown,
    Upload,
    Download,
    Phone,
    MessageCircle,
    Calendar,
    Clock,
    TriangleAlert,
    Info,
    Lock,
    Key,
    Activity,
    History,
    Bell,
    Send,
    Bold,
    Italic,
    Heading2,
    Heading3,
    List,
    Link,
    Menu,
    Filter,
    RefreshCw,
    ArrowLeft,
    ArrowUpRight,
    Save,
    CircleCheck,
    CircleX,
    Building2,
};

export function renderAdminIcons(root = document) {
    createIcons({
        icons,
        root,
        attrs: { 'stroke-width': 1.75 },
    });
}

window.renderAdminIcons = renderAdminIcons;

Alpine.data('markdownToolbar', () => ({
    wrap(before, after = '', placeholder = 'text') {
        const el = this.$refs.textarea;
        if (!el) return;
        const start = el.selectionStart ?? 0;
        const end = el.selectionEnd ?? 0;
        const val = el.value;
        const selected = val.slice(start, end) || placeholder;
        const replacement = `${before}${selected}${after}`;
        el.value = val.slice(0, start) + replacement + val.slice(end);
        el.focus();
        el.setSelectionRange(start + before.length, start + before.length + selected.length);
        el.dispatchEvent(new Event('input', { bubbles: true }));
    },
    linePrefix(prefix, placeholder = 'Heading') {
        const el = this.$refs.textarea;
        if (!el) return;
        const start = el.selectionStart ?? 0;
        const end = el.selectionEnd ?? 0;
        const val = el.value;
        const selected = val.slice(start, end) || placeholder;
        const needNewline = start > 0 && val[start - 1] !== '\n' ? '\n' : '';
        const formatted = selected
            .split('\n')
            .map((line) => `${prefix}${line}`)
            .join('\n');
        el.value = val.slice(0, start) + needNewline + formatted + val.slice(end);
        el.focus();
        el.dispatchEvent(new Event('input', { bubbles: true }));
    },
    insertLink() {
        const el = this.$refs.textarea;
        if (!el) return;
        const start = el.selectionStart ?? 0;
        const end = el.selectionEnd ?? 0;
        const val = el.value;
        const label = val.slice(start, end) || 'link text';
        const snippet = `[${label}](https://)`;
        el.value = val.slice(0, start) + snippet + val.slice(end);
        el.focus();
        const urlStart = start + label.length + 3;
        el.setSelectionRange(urlStart, urlStart + 8);
        el.dispatchEvent(new Event('input', { bubbles: true }));
    },
}));

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    renderAdminIcons();
});
