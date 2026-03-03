<td colspan="100" class="fi-ta-content-footer-cell">
    <div style="display: flex; justify-content: flex-end; padding: 1rem 1.5rem; border-top: 1px solid rgba(0,0,0,0.05);">
        <a href="{{ $url }}"
            class="group"
            style="display: inline-flex; align-items: center; gap: 0.25rem; font-size: 0.875rem; font-weight: 600; color: rgb(var(--primary-600)); text-decoration: none; transition: color 0.15s ease-in-out; white-space: nowrap;">
            <span class="hover:underline" style="transition: all 0.2s;">{{ $label }}</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                style="width: 1rem; height: 1rem; transition: transform 0.2s;"
                class="group-hover:translate-x-1"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14m-7-7 7 7-7 7" />
            </svg>
        </a>
    </div>
</td>
<style>
    .fi-ta-content-footer-cell a:hover {
        color: rgb(var(--primary-500)) !important;
    }

    .fi-ta-content-footer-cell a:hover span {
        text-decoration: underline;
    }
</style>