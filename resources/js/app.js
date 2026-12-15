import {
    ArrowLeft, ArrowRight, ArrowUpRight, BookOpen, CalendarDays, ChartNoAxesColumn,
    ChevronDown, ChevronRight, CircleUserRound, ClipboardCheck, ClipboardList, Clock3,
    ContactRound, createIcons, Eye, EyeOff, FilePenLine, FileText, Flag, GraduationCap,
    House, KeyRound, Link, ListChecks, LockKeyhole, LogOut, Mail, Menu, Minus, Plus,
    School, Send, Settings, ShieldCheck, UserRound, UserRoundCheck, Users, X,
} from 'lucide';

createIcons({
    icons: {
        ArrowLeft, ArrowRight, ArrowUpRight, BookOpen, CalendarDays, ChartNoAxesColumn,
        ChevronDown, ChevronRight, CircleUserRound, ClipboardCheck, ClipboardList, Clock3,
        ContactRound, Eye, EyeOff, FilePenLine, FileText, Flag, GraduationCap, House,
        KeyRound, Link, ListChecks, LockKeyhole, LogOut, Mail, Menu, Minus, Plus, School,
        Send, Settings, ShieldCheck, UserRound, UserRoundCheck, Users, X,
    },
    attrs: { 'aria-hidden': 'true' },
});

const dialogs = document.querySelectorAll('.modal');
if (dialogs.length) {
    import('bootstrap/js/dist/modal').then(({ default: Modal }) => {
        dialogs.forEach((element, index) => {
            const title = element.querySelector('.modal-title');
            if (title) {
                title.id ||= 'dialog-title-' + index;
                element.setAttribute('aria-labelledby', title.id);
            }
            Modal.getOrCreateInstance(element);
        });
    });
}

const navTrigger = document.querySelector('[data-nav-open]');
const sidebar = document.querySelector('#workspace-sidebar');
const scrim = document.querySelector('.nav-scrim');
const mobile = matchMedia('(max-width: 850px)');

function setNavigation(open, returnFocus = true) {
    if (!sidebar || !navTrigger || !scrim) return;

    document.body.toggleAttribute('data-nav-open', open);
    navTrigger.setAttribute('aria-expanded', String(open));
    scrim.hidden = !open;

    const frame = document.querySelector('.workspace-frame');
    frame.inert = open;
    if (open) sidebar.querySelector('.sidebar-close')?.focus();
    else if (returnFocus) navTrigger.focus();
}

navTrigger?.addEventListener('click', () => setNavigation(true));
document.querySelectorAll('[data-nav-close]').forEach(button => {
    button.addEventListener('click', () => setNavigation(false));
});
mobile.addEventListener('change', () => setNavigation(false, false));

const examListOptions = document.querySelector('[data-exam-list-options]');
if (examListOptions) {
    const narrowList = matchMedia('(max-width: 639px)');
    const updateOptions = () => { examListOptions.open = !narrowList.matches; };
    updateOptions();
    narrowList.addEventListener('change', updateOptions);
}

document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    if (document.body.hasAttribute('data-nav-open')) setNavigation(false);
    const popover = document.querySelector('[data-popover][open]');
    if (popover) {
        popover.open = false;
        popover.querySelector('summary')?.focus();
    }
});

document.addEventListener('click', event => {
    document.querySelectorAll('[data-popover][open]').forEach(popover => {
        if (!popover.contains(event.target)) popover.open = false;
    });
});

document.querySelectorAll('[data-card-toggle]').forEach(toggle => {
    toggle.addEventListener('click', () => {
        const card = toggle.closest('.card');
        if (!card) return;
        const collapsed = card.toggleAttribute('data-collapsed');
        toggle.setAttribute('aria-expanded', String(!collapsed));
        toggle.setAttribute('aria-label', collapsed ? 'Buka panel' : 'Ciutkan panel');
    });
});

document.querySelectorAll('[data-password-toggle]').forEach(toggle => {
    toggle.addEventListener('click', () => {
        const field = document.getElementById(toggle.dataset.passwordToggle);
        if (!field) return;
        const show = field.type === 'password';
        field.type = show ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', String(show));
        toggle.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
});

document.querySelectorAll('.form-group').forEach((group, index) => {
    const label = group.querySelector('label');
    const fields = group.querySelectorAll('input:not([type="hidden"]), select, textarea');
    if (!label || label.control || fields.length !== 1) return;

    const field = fields[0];
    const declaredId = label.htmlFor;
    field.id ||= declaredId && !document.getElementById(declaredId) ? declaredId : 'form-field-' + index;
    label.htmlFor = field.id;
});

const jakartaTime = new Intl.DateTimeFormat('id-ID', {
    timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23'
});
const clocks = document.querySelectorAll('.live-clock');
if (clocks.length) {
    const tick = () => clocks.forEach(clock => {
        clock.textContent = jakartaTime.format(new Date()).replace(/\./g, ':');
    });
    tick();
    setInterval(tick, 1000);
}
