// <x-ui::toastr>: toast stack for session flashes and `ui-notify` window events.
// CSP-safe: templates only read properties / call methods, all logic lives here.
{
    const MAX = 20;

    const VARIANTS = {
        success: {
            box: 'border-green-500/40',
            icon: 'text-green-600 dark:text-green-400',
            title: 'text-green-700 dark:text-green-300',
            path: 'M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z',
        },
        info: {
            box: 'border-sky-500/40',
            icon: 'text-sky-600 dark:text-sky-400',
            title: 'text-sky-700 dark:text-sky-300',
            path: 'M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z',
        },
        warning: {
            box: 'border-amber-500/40',
            icon: 'text-amber-600 dark:text-amber-400',
            title: 'text-amber-700 dark:text-amber-300',
            path: 'M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495ZM10 5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 5Zm0 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z',
        },
        danger: {
            box: 'border-red-500/40',
            icon: 'text-red-600 dark:text-red-400',
            title: 'text-red-700 dark:text-red-300',
            path: 'M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z',
        },
        message: {
            box: 'border-zinc-200 dark:border-zinc-700',
            icon: '',
            title: 'text-zinc-900 dark:text-white',
            path: '',
        },
    };

    const register = () => {
        Alpine.data('uiToastr', () => ({
            notifications: [],
            duration: 8000,
            seq: 0,

            init() {
                // Children call remove() without a receiver; under the CSP evaluator `this`
                // would be the merged scope, so bind it once.
                this.remove = this.remove.bind(this);

                const raw = this.$el.dataset.flash;
                (raw ? JSON.parse(raw) : []).forEach((flash) => this.add(flash));
            },

            onNotify(event) {
                const detail = Array.isArray(event.detail) ? event.detail[0] : event.detail;
                this.add(detail || {});
            },

            add({ variant = 'info', title = null, message = null, sender = null }) {
                if (!VARIANTS[variant]) {
                    variant = 'info';
                }
                if (this.notifications.length >= MAX) {
                    this.notifications.splice(0, this.notifications.length - (MAX - 1));
                }
                this.notifications.push({ id: ++this.seq, variant, title, message, sender });
            },

            remove(id) {
                this.notifications = this.notifications.filter((n) => n.id !== id);
            },
        }));

        Alpine.data('uiToastrItem', (notification, duration, remove) => ({
            isVisible: false,
            timeout: null,

            init() {
                this.$nextTick(() => {
                    this.isVisible = true;
                });
                this.resume();
            },

            get variant() {
                return VARIANTS[notification.variant];
            },
            get boxClass() {
                return this.variant.box;
            },
            get iconClass() {
                return this.variant.icon;
            },
            get titleClass() {
                return this.variant.title;
            },
            get iconPath() {
                return this.variant.path;
            },
            get hasIcon() {
                return notification.variant !== 'message';
            },
            get hasAvatar() {
                return !!(notification.sender && notification.sender.avatar);
            },
            get avatar() {
                return this.hasAvatar ? notification.sender.avatar : '';
            },
            get heading() {
                return notification.variant === 'message' && notification.sender
                    ? notification.sender.name
                    : notification.title;
            },

            pause() {
                clearTimeout(this.timeout);
            },
            resume() {
                clearTimeout(this.timeout);
                this.timeout = setTimeout(() => this.dismiss(), duration);
            },
            dismiss() {
                clearTimeout(this.timeout);
                this.isVisible = false;
                setTimeout(() => remove(notification.id), 200);
            },
        }));
    };

    if (window.Alpine) {
        register();
    } else {
        document.addEventListener('alpine:init', register);
    }
}
