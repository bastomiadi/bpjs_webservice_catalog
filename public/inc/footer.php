<?php
/**
 * Dynamic Footer Component
 * Usage: include 'inc/footer.php';
 * 
 * Variables required:
 * - $showSidebar: whether to show sidebar (default: true)
 * - $modules: array of modules for sidebar (required if $showSidebar is true)
 * - $selectedMod: currently selected module key
 * - $selectedSub: currently selected sub-module key
 * 
 */

$showSidebar = $showSidebar ?? true;
?>

<?php if ($showSidebar): ?>
    <!-- ===== SIDEBAR ===== -->
    <aside class="w-72 bg-white border-r border-gray-200 flex flex-col flex-shrink-0 shadow-lg">

        <!-- Search -->
        <div class="p-3 border-b border-gray-200">
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-2a7 7 0 11-5-12"/>
                </svg>
                <input
                    type="text"
                    id="sidebarSearch"
                    placeholder="Cari modul, endpoint, path, method..."
                    autocomplete="off"
                    class="w-full bg-gray-50 border border-gray-200 rounded-lg pl-9 pr-8 py-2 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-400/50 focus:border-primary-400"
                >
                <button
                    type="button"
                    id="clearSidebarSearch"
                    title="Hapus pencarian"
                    class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 p-0.5 rounded"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Module List -->
        <nav class="flex-1 overflow-y-auto sidebar-scroll p-2 space-y-1" id="moduleNav">

            <?php if (isset($modules) && is_array($modules)): ?>
                <?php foreach ($modules as $modKey => $mod): ?>
                    <?php
                    $isActive   = ($modKey === $selectedMod);
                    $subCount   = count($mod['sub_modules']);
                    $expanded   = $isActive || $selectedSub !== null;
                    $modIcon = $mod['icon'] ?? '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V9m6 8V9m-6 8h6"/></svg>';
                    $modLabel = $mod['label'] ?? $modKey;
                    $modSearchText = strtolower(trim($modLabel . ' ' . $modKey . ' ' . ($mod['description'] ?? '')));
                    ?>
                    <div
                        class="module-group"
                        data-module="<?= htmlspecialchars($modKey) ?>"
                        data-module-search="<?= htmlspecialchars($modSearchText) ?>"
                        data-default-expanded="<?= $expanded ? '1' : '0' ?>"
                    >

                        <!-- Module Header -->
                        <button
                            type="button"
                            onclick="toggleModule('<?= htmlspecialchars($modKey) ?>')"
                            class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-left transition-all duration-200
                                <?= $isActive 
                                    ? 'bg-primary-500 text-white shadow-lg shadow-primary-500/30' 
                                    : 'text-gray-700 hover:bg-gray-100' ?>"
                        >
                            <span class="text-lg flex-shrink-0"><?= is_string($modIcon) ? $modIcon : $modIcon ?></span>
                            <span class="flex-1 font-semibold text-sm truncate"><?= htmlspecialchars($modLabel) ?></span>
                            <span class="module-count text-xs bg-gray-200 text-gray-600 px-1.5 py-0.5 rounded-full flex-shrink-0" data-total="<?= $subCount ?>"><?= $subCount ?></span>
                            <svg id="arrow-<?= htmlspecialchars($modKey) ?>" class="w-4 h-4 flex-shrink-0 transition-transform <?= $expanded ? 'rotate-90' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>

                        <!-- Sub-modules -->
                        <div id="subs-<?= htmlspecialchars($modKey) ?>" data-expanded="<?= $expanded ? '1' : '0' ?>" class="overflow-hidden transition-all duration-200 <?= $expanded ? 'opacity-100' : 'max-h-0 opacity-0' ?>">
                            <div class="ml-4 mt-1 space-y-0.5 border-l-2 border-gray-200 pl-2 pb-2">

                                <?php if (isset($mod['sub_modules']) && is_array($mod['sub_modules'])): ?>
                                    <?php foreach ($mod['sub_modules'] as $sub): ?>
                                        <?php
                                        $subActive = ($modKey === $selectedMod && $sub['key'] === $selectedSub);
                                        $subSearchText = strtolower(trim(
                                            ($sub['method'] ?? '') . ' ' .
                                            ($sub['label'] ?? '') . ' ' .
                                            ($sub['path'] ?? '') . ' ' .
                                            ($sub['description'] ?? '') . ' ' .
                                            ($sub['key'] ?? '')
                                        ));
                                        ?>
                                        <a
                                            href="?module=<?= urlencode($modKey) ?>&sub=<?= urlencode($sub['key']) ?>"
                                            data-sub="<?= htmlspecialchars($sub['key']) ?>"
                                            data-search="<?= htmlspecialchars($subSearchText) ?>"
                                            title="<?= htmlspecialchars(($sub['method'] ?? '') . ' ' . ($sub['path'] ?? '')) ?>"
                                            class="sub-item flex items-center gap-2 px-2.5 py-1.5 rounded-md text-xs transition-all duration-200
                                                <?= $subActive
                                                    ? 'bg-primary-500/20 text-primary-700 border border-primary-500/50'
                                                    : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900' ?>"
                                        >
                                            <span class="method-<?= strtolower($sub['method']) ?> font-mono font-bold text-[10px] w-10 text-center flex-shrink-0">
                                                <?= $sub['method'] ?>
                                            </span>
                                            <span class="truncate"><?= htmlspecialchars($sub['label']) ?></span>
                                        </a>
                                    <?php endforeach; ?>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <div id="sidebarSearchEmpty" class="hidden px-3 py-6 text-center text-xs text-gray-400">
                Tidak ada modul atau endpoint yang cocok.
            </div>

        </nav>

        <!-- Sidebar Footer -->
        <div class="p-3 border-t border-gray-200 text-[10px] text-gray-500 text-center">
            BPJS Kesehatan API Catalog v1.0
        </div>
    </aside>
<?php endif; ?>

<!-- ===== MAIN CONTENT ===== -->
<main class="<?= $showSidebar ? '' : 'w-full' ?> flex-1 <?= $showSidebar ? 'overflow-y-auto' : 'overflow-hidden' ?> bg-white">

    <script>
        function setModuleExpanded(key, expanded) {
            const subs  = document.getElementById('subs-' + key);
            const arrow = document.getElementById('arrow-' + key);
            if (!subs) return;

            if (expanded) {
                subs.classList.remove('max-h-0', 'opacity-0');
                subs.classList.add('opacity-100');
                subs.style.maxHeight = 'none';
                if (arrow) arrow.classList.add('rotate-90');
            } else {
                subs.classList.remove('opacity-100');
                subs.classList.add('max-h-0', 'opacity-0');
                subs.style.maxHeight = '0px';
                if (arrow) arrow.classList.remove('rotate-90');
            }
            subs.dataset.expanded = expanded ? '1' : '0';
        }

        // Toggle module accordion
        function toggleModule(key) {
            const subs = document.getElementById('subs-' + key);
            if (!subs) return;

            const isOpen    = subs.dataset.expanded === '1';
            const nextState = !isOpen;
            setModuleExpanded(key, nextState);

            const grp = subs.closest('.module-group');
            const searchInput = document.getElementById('sidebarSearch');
            if (grp && (!searchInput || !searchInput.value.trim())) {
                grp.dataset.userExpanded = nextState ? '1' : '0';
            }
        }

        // Select endpoint from left list
        function selectEndpoint(key) {
            const form = document.createElement('form');
            form.method = 'GET';
            form.action = '';
            const modInput = document.createElement('input');
            modInput.type  = 'hidden';
            modInput.name  = 'module';
            modInput.value = '<?= htmlspecialchars($selectedMod ?? '') ?>';
            const subInput = document.createElement('input');
            subInput.type  = 'hidden';
            subInput.name  = 'sub';
            subInput.value = key;
            form.appendChild(modInput);
            form.appendChild(subInput);
            document.body.appendChild(form);
            form.submit();
        }

        // Copy response to clipboard
        function copyResponse() {
            const text = document.getElementById("responseBody").textContent;
            const clip = navigator.clipboard;
            if (clip && clip.writeText) {
                clip.writeText(text).then(() => {
                    alert("Response copied to clipboard!");
                });
            } else {
                const ta = document.createElement("textarea");
                ta.value = text;
                ta.style.position = "fixed";
                ta.style.left = "-9999px";
                document.body.appendChild(ta);
                ta.select();
                document.execCommand("copy");
                ta.remove();
                alert("Response copied to clipboard!");
            }
        }
        // Sidebar search filter
        (function () {
            const searchInput = document.getElementById('sidebarSearch');
            const clearBtn    = document.getElementById('clearSidebarSearch');
            const emptyState  = document.getElementById('sidebarSearchEmpty');
            if (!searchInput) return;

            function filterSidebar() {
                const rawQuery = searchInput.value.trim().toLowerCase();
                const tokens   = rawQuery ? rawQuery.split(/\s+/) : [];
                let visibleGroups = 0;

                if (clearBtn) {
                    clearBtn.classList.toggle('hidden', rawQuery === '');
                }

                document.querySelectorAll('.module-group').forEach(function (grp) {
                    const modKey    = grp.dataset.module;
                    const modSearch = grp.dataset.moduleSearch || '';
                    const subItems  = grp.querySelectorAll('.sub-item');
                    const countEl   = grp.querySelector('.module-count');
                    const total     = countEl ? countEl.dataset.total : String(subItems.length);

                    if (tokens.length === 0) {
                        grp.style.display = '';
                        subItems.forEach(function (s) {
                            s.style.display = '';
                        });
                        if (countEl) countEl.textContent = total;
                        const shouldExpand = (grp.dataset.userExpanded ?? grp.dataset.defaultExpanded) === '1';
                        setModuleExpanded(modKey, shouldExpand);
                        visibleGroups++;
                        return;
                    }

                    let matchedSubs = 0;
                    subItems.forEach(function (s) {
                        const combined = modSearch + ' ' + (s.dataset.search || s.textContent.toLowerCase());
                        const isMatch  = tokens.every(function (t) { return combined.includes(t); });
                        s.style.display = isMatch ? '' : 'none';
                        if (isMatch) matchedSubs++;
                    });

                    const groupMatch = matchedSubs > 0 || tokens.every(function (t) { return modSearch.includes(t); });
                    grp.style.display = groupMatch ? '' : 'none';

                    if (groupMatch) {
                        visibleGroups++;
                        if (countEl) {
                            countEl.textContent = matchedSubs === subItems.length
                                ? total
                                : matchedSubs + '/' + total;
                        }
                        setModuleExpanded(modKey, true);
                    }
                });

                if (emptyState) {
                    emptyState.classList.toggle('hidden', tokens.length === 0 || visibleGroups > 0);
                }
            }

            searchInput.addEventListener('input', filterSidebar);
            searchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && searchInput.value !== '') {
                    searchInput.value = '';
                    filterSidebar();
                }
            });

            if (clearBtn) {
                clearBtn.addEventListener('click', function () {
                    searchInput.value = '';
                    filterSidebar();
                    searchInput.focus();
                });
            }
        })();

        // Persist form data after submission
        function getStorageKey() {
            return 'bpjs_form_' + <?= json_encode($selectedMod ?? '') ?> + '_' + <?= json_encode($selectedSub ?? '') ?>;
        }

        function saveFormData() {
            const formData = {};
            const inputs = document.querySelectorAll('input[type="text"], input[type="number"], textarea');
            inputs.forEach(function(input) {
                if (input.name) {
                    formData[input.name] = input.value;
                }
            });
            localStorage.setItem(getStorageKey(), JSON.stringify(formData));
        }

        function restoreFormData() {
            const saved = localStorage.getItem(getStorageKey());
            if (!saved) return;
            const formData = JSON.parse(saved);
            Object.keys(formData).forEach(function(name) {
                const input = document.querySelector('[name="' + name + '"]');
                if (input) {
                    input.value = formData[name];
                }
            });
        }

        // Save form data on input/change
        document.addEventListener('input', function(e) {
            if (e.target.closest('form')) {
                saveFormData();
            }
        });

        document.addEventListener('change', function(e) {
            if (e.target.closest('form')) {
                saveFormData();
            }
        });

        // Restore form data on page load
        document.addEventListener('DOMContentLoaded', restoreFormData);
    </script>
</main>

</body>
</html>
