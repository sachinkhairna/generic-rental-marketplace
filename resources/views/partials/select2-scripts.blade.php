{{-- Global Select2 Auto-Initializer (handles static selects, modals, dynamic rows & native change listeners) --}}
<script>
    (function () {
        function getEmptyPlaceholder($select) {
            const explicit = $select.attr('data-placeholder') || $select.attr('placeholder');
            if (explicit) return explicit;

            const $firstEmpty = $select.find('option[value=""]').first();
            return $firstEmpty.length ? $.trim($firstEmpty.text()) : 'Select an option';
        }

        function resolveSelectWidth($select) {
            const explicit = $select.attr('data-width');
            if (explicit) return explicit;

            if ($select.hasClass('w-full') || $select.hasClass('block')) {
                return '100%';
            }

            if ($select.closest('.dataTables_length').length) {
                return '85px';
            }

            // Preserve intrinsic inline toolbar width (e.g. sort or entries dropdowns) with comfortable search room
            const measuredWidth = $select.outerWidth();
            return measuredWidth ? Math.max(measuredWidth + 24, 150) + 'px' : 'resolve';
        }

        function resolveContainerClasses($select) {
            const classes = [];
            const cls = $select.attr('class') || '';

            if (cls.includes('border-red-500')) {
                classes.push('select2-error');
            }
            if ((cls.includes('py-1') || cls.includes('py-2 ')) && !cls.includes('py-2.5')) {
                classes.push('select2-compact');
            }

            return classes.join(' ');
        }

        function initSingleSelect($, el) {
            const $select = $(el);

            if (
                $select.hasClass('no-select2') ||
                el.hasAttribute('data-no-select2') ||
                $select.hasClass('select2-hidden-accessible')
            ) {
                return;
            }

            const isMultiple = Boolean(el.multiple);
            const isRequired = Boolean(el.required);
            const hasEmptyOption = $select.find('option[value=""]').length > 0;
            const hideSearch = el.getAttribute('data-hide-search') === 'true';
            const minSearchAttr = el.getAttribute('data-minimum-results-for-search');
            const minResultsForSearch = hideSearch
                ? Infinity
                : (minSearchAttr !== null ? parseInt(minSearchAttr, 10) : 0);

            const allowClearAttr = el.getAttribute('data-allow-clear');
            const allowClear = allowClearAttr !== null
                ? allowClearAttr === 'true'
                : (!isMultiple && !isRequired && hasEmptyOption);

            const placeholder = getEmptyPlaceholder($select);
            const $modalParent = $select.closest('.fixed.inset-0, [role="dialog"], .modal');
            const $scrollMain = $select.closest('main');

            // Keep .select2-hidden-accessible confined so position:absolute never inflates documentElement height
            const $parent = $select.parent();
            if ($parent.length && window.getComputedStyle($parent[0]).position === 'static') {
                $parent.css('position', 'relative');
            }

            const options = {
                width: resolveSelectWidth($select),
                minimumResultsForSearch: minResultsForSearch,
                containerCssClass: resolveContainerClasses($select),
                language: {
                    noResults: function () {
                        return 'No matching options found';
                    }
                }
            };

            if (placeholder && (hasEmptyOption || allowClear || isMultiple)) {
                options.placeholder = placeholder;
                options.allowClear = allowClear;
            }

            if ($modalParent.length) {
                options.dropdownParent = $modalParent.first();
            } else if ($scrollMain.length) {
                options.dropdownParent = $scrollMain.first();
            }

            $select.select2(options);

            // Bridge Select2 selections to native addEventListener('change', ...) listeners
            // without double-firing existing jQuery .on('change') or inline onchange="" handlers.
            $select.on('select2:select select2:clear', function () {
                if (this.dataset.s2Bridging) return;

                const events = $._data ? $._data(this, 'events') : null;
                const hasJqChange = Boolean(events && events.change && events.change.length);

                if (!hasJqChange && typeof this.onchange !== 'function') {
                    this.dataset.s2Bridging = '1';
                    try {
                        this.dispatchEvent(new Event('change', { bubbles: true }));
                    } finally {
                        delete this.dataset.s2Bridging;
                    }
                }
            });
        }

        window.initSelect2 = function (root) {
            if (!window.jQuery || !window.jQuery.fn || !window.jQuery.fn.select2) {
                return;
            }

            const $ = window.jQuery;
            const scope = root || document;

            if (scope.nodeType === 1 && scope.tagName === 'SELECT') {
                initSingleSelect($, scope);
                return;
            }

            if (scope.querySelectorAll) {
                scope.querySelectorAll('select').forEach(function (el) {
                    initSingleSelect($, el);
                });
            }
        };

        window.syncSelect2 = function (selectorOrEl) {
            if (!window.jQuery || !window.jQuery.fn || !window.jQuery.fn.select2) {
                return;
            }
            const $el = window.jQuery(selectorOrEl);
            if ($el.length) {
                $el.filter('select.select2-hidden-accessible').trigger('change.select2');
            }
        };

        function bootSelect2() {
            window.initSelect2(document);

            // Focus the search box automatically whenever a Select2 opens
            if (window.jQuery) {
                window.jQuery(document).on('select2:open', function () {
                    setTimeout(function () {
                        const searchField = document.querySelector('.select2-container--open .select2-dropdown .select2-search__field');
                        if (searchField) {
                            searchField.placeholder = 'Type to search & filter...';
                            searchField.focus();
                        }
                    }, 0);
                });
            }

            // Keep Select2 synced on native form.reset()
            document.addEventListener('reset', function (e) {
                if (!e.target || !window.jQuery) return;
                setTimeout(function () {
                    window.syncSelect2(window.jQuery(e.target).find('select'));
                }, 0);
            });

            // Auto-enhance dynamically inserted <select> elements and option updates
            if (typeof MutationObserver !== 'undefined' && document.body) {
                const observer = new MutationObserver(function (mutations) {
                    mutations.forEach(function (mutation) {
                        if (mutation.type !== 'childList') return;

                        if (
                            mutation.target &&
                            mutation.target.tagName === 'SELECT' &&
                            mutation.target.classList.contains('select2-hidden-accessible')
                        ) {
                            window.syncSelect2(mutation.target);
                            return;
                        }

                        mutation.addedNodes.forEach(function (node) {
                            if (node.nodeType !== 1) return;
                            if (node.classList && node.classList.contains('select2-container')) return;

                            if (node.tagName === 'SELECT' || (node.querySelector && node.querySelector('select'))) {
                                window.initSelect2(node);
                            }
                        });
                    });
                });

                observer.observe(document.body, { childList: true, subtree: true });
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', bootSelect2);
        } else {
            bootSelect2();
        }
    })();
</script>
