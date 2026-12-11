(function (window, document) {
    'use strict';

    var styleInjected = false;

    function injectStyles() {
        if (styleInjected) return;
        styleInjected = true;

        var css = [
            '.drag-order-item { cursor: grab; transition: background-color 0.15s ease, box-shadow 0.15s ease; }',
            '.drag-order-item.is-dragging { opacity: 0.55; background-color: #eff6ff !important; outline: 2px dashed #2563eb; cursor: grabbing !important; }',
            '.drag-handle { cursor: grab; touch-action: none; user-select: none; -webkit-user-select: none; display: inline-flex; align-items: center; justify-content: center; padding: 4px 6px; border-radius: 4px; color: #64748b; }',
            '.drag-handle:hover { color: #1e293b; background: rgba(148, 163, 184, 0.18); }',
            '.drag-order-status { display: inline-flex; align-items: center; gap: 6px; font-size: 12.5px; font-weight: 600; padding: 5px 12px; border-radius: 999px; transition: opacity 0.25s ease; }',
            '.drag-order-status.is-saving { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }',
            '.drag-order-status.is-saved { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }',
            '.drag-order-status.is-error { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }'
        ].join('\n');

        var style = document.createElement('style');
        style.textContent = css;
        document.head.appendChild(style);
    }

    /**
     * Enable pointer-based drag-and-drop reordering with edge auto-scrolling.
     *
     * @param {Object} opts
     * @param {HTMLElement} opts.container
     * @param {string} opts.itemSelector
     * @param {'vertical'|'grid'} [opts.mode='vertical']
     * @param {string} [opts.groupAttr]
     * @param {string} [opts.ignoreSelector]
     * @param {Function} [opts.onReorder]
     */
    function initDragOrderList(opts) {
        if (!opts || !opts.container) return;
        injectStyles();

        var container = opts.container;
        var itemSelector = opts.itemSelector;
        var mode = opts.mode || 'vertical';
        var groupAttr = opts.groupAttr || null;
        var ignoreSelector = opts.ignoreSelector || 'input, button, a, select, textarea, label, form';
        var onReorder = typeof opts.onReorder === 'function' ? opts.onReorder : null;

        var dragState = null;
        var rafId = null;

        // Prevent native browser image/link ghosting from hijacking pointer drag.
        container.addEventListener('dragstart', function (e) {
            if (e.target && e.target.closest(itemSelector)) {
                e.preventDefault();
            }
        });

        function getEligibleSiblings(dragEl) {
            var groupVal = groupAttr ? dragEl.getAttribute(groupAttr) : null;
            var all = container.querySelectorAll(itemSelector);
            var list = [];
            for (var i = 0; i < all.length; i++) {
                var el = all[i];
                if (el === dragEl) continue;
                if (el.parentElement !== container) continue;
                if (el.offsetParent === null) continue;
                if (groupAttr && el.getAttribute(groupAttr) !== groupVal) continue;
                list.push(el);
            }
            return list;
        }

        function isBeforeInDom(a, b) {
            return Boolean(a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING);
        }

        function updatePosition(clientX, clientY) {
            if (!dragState || !dragState.active) return;
            var dragEl = dragState.el;
            var siblings = getEligibleSiblings(dragEl);
            if (!siblings.length) return;

            if (mode === 'vertical') {
                for (var i = 0; i < siblings.length; i++) {
                    var sib = siblings[i];
                    var rect = sib.getBoundingClientRect();
                    var midY = rect.top + rect.height / 2;

                    if (isBeforeInDom(dragEl, sib) && clientY > midY) {
                        container.insertBefore(dragEl, sib.nextElementSibling);
                        dragState.changed = true;
                        break;
                    }
                    if (!isBeforeInDom(dragEl, sib) && clientY < midY) {
                        container.insertBefore(dragEl, sib);
                        dragState.changed = true;
                        break;
                    }
                }
            } else {
                for (var j = 0; j < siblings.length; j++) {
                    var tile = siblings[j];
                    var tRect = tile.getBoundingClientRect();
                    var inRow = clientY >= tRect.top - 6 && clientY <= tRect.bottom + 6;
                    var inCol = clientX >= tRect.left - 6 && clientX <= tRect.right + 6;
                    if (!inRow || !inCol) continue;

                    if (isBeforeInDom(dragEl, tile) && clientX > tRect.left + tRect.width * 0.35) {
                        container.insertBefore(dragEl, tile.nextElementSibling);
                        dragState.changed = true;
                        break;
                    }
                    if (!isBeforeInDom(dragEl, tile) && clientX < tRect.left + tRect.width * 0.65) {
                        container.insertBefore(dragEl, tile);
                        dragState.changed = true;
                        break;
                    }
                }
            }
        }

        function autoScrollTick() {
            if (!dragState || !dragState.active) {
                rafId = null;
                return;
            }
            var edge = 85;
            var vh = window.innerHeight || document.documentElement.clientHeight;
            var dy = 0;

            if (dragState.lastY < edge) {
                dy = -Math.max(4, Math.ceil((edge - dragState.lastY) / 5));
            } else if (dragState.lastY > vh - edge) {
                dy = Math.max(4, Math.ceil((dragState.lastY - (vh - edge)) / 5));
            }

            if (dy !== 0) {
                window.scrollBy(0, dy);
                updatePosition(dragState.lastX, dragState.lastY);
            }

            rafId = window.requestAnimationFrame(autoScrollTick);
        }

        function cleanupDrag() {
            if (rafId !== null) {
                window.cancelAnimationFrame(rafId);
                rafId = null;
            }
            document.removeEventListener('pointermove', onPointerMove);
            document.removeEventListener('pointerup', onPointerUp);
            document.removeEventListener('pointercancel', onPointerUp);

            if (!dragState) return;
            var state = dragState;
            dragState = null;

            if (state.active) {
                state.el.classList.remove('is-dragging');
                document.body.style.userSelect = '';
                if (state.changed && onReorder) {
                    onReorder(container, state.el);
                }
            }
        }

        function onPointerMove(e) {
            if (!dragState) return;
            dragState.lastX = e.clientX;
            dragState.lastY = e.clientY;

            if (!dragState.active) {
                var dx = Math.abs(e.clientX - dragState.startX);
                var dy = Math.abs(e.clientY - dragState.startY);
                if (dx < 5 && dy < 5) return;

                dragState.active = true;
                dragState.el.classList.add('is-dragging');
                document.body.style.userSelect = 'none';
                if (rafId === null) {
                    rafId = window.requestAnimationFrame(autoScrollTick);
                }
            }

            updatePosition(e.clientX, e.clientY);
        }

        function onPointerUp() {
            cleanupDrag();
        }

        container.addEventListener('pointerdown', function (e) {
            if (e.button !== 0 && e.pointerType === 'mouse') return;

            var item = e.target && e.target.closest(itemSelector);
            if (!item || item.parentElement !== container) return;

            var handle = e.target.closest('.drag-handle');
            if (!handle) {
                // On touch, require dragging from the grip handle so normal page scrolling works.
                if (e.pointerType !== 'mouse') return;
                if (e.target.closest(ignoreSelector)) return;
            }

            if (getEligibleSiblings(item).length === 0) return;

            dragState = {
                el: item,
                startX: e.clientX,
                startY: e.clientY,
                lastX: e.clientX,
                lastY: e.clientY,
                active: false,
                changed: false
            };

            document.addEventListener('pointermove', onPointerMove);
            document.addEventListener('pointerup', onPointerUp);
            document.addEventListener('pointercancel', onPointerUp);
        });
    }

    /**
     * Submit an order form via AJAX with debouncing and a live status indicator.
     */
    function createOrderAutoSaver(form, statusEl) {
        var timer = null;
        var hideTimer = null;
        var activeController = null;

        function setStatus(state, text) {
            if (!statusEl) return;
            if (hideTimer) {
                clearTimeout(hideTimer);
                hideTimer = null;
            }
            statusEl.className = 'drag-order-status is-' + state;
            if (state === 'saving') {
                statusEl.innerHTML = '<i class="fas fa-spinner fa-spin"></i> ' + text;
            } else if (state === 'saved') {
                statusEl.innerHTML = '<i class="fas fa-check-circle"></i> ' + text;
                hideTimer = setTimeout(function () {
                    statusEl.style.display = 'none';
                }, 2500);
            } else {
                statusEl.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + text;
            }
            statusEl.style.display = 'inline-flex';
        }

        function saveNow() {
            if (!form) return;
            if (activeController && typeof activeController.abort === 'function') {
                activeController.abort();
            }
            activeController = typeof AbortController !== 'undefined' ? new AbortController() : null;

            setStatus('saving', 'Saving order...');

            var formData = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                body: formData,
                signal: activeController ? activeController.signal : undefined
            })
                .then(function (resp) {
                    return resp.json().catch(function () { return {}; }).then(function (data) {
                        if (!resp.ok || data.ok === false) {
                            throw new Error(data.message || 'Could not save order');
                        }
                        setStatus('saved', 'Order saved');
                    });
                })
                .catch(function (err) {
                    if (err && err.name === 'AbortError') return;
                    setStatus('error', err && err.message ? err.message : 'Save failed — click Save Order');
                });
        }

        return function scheduleSave(delayMs) {
            if (timer) clearTimeout(timer);
            timer = setTimeout(saveNow, typeof delayMs === 'number' ? delayMs : 150);
        };
    }

    window.AdminDragOrder = {
        init: initDragOrderList,
        createAutoSaver: createOrderAutoSaver
    };
})(window, document);
