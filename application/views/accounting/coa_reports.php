<?php
$catalog = array();
$totalGroups = 0;
$totalLedgers = 0;
$totalParticulars = 0;

foreach ($heads as $head)
  {
  $groups = $this->db->select('*')
                     ->from('major_atype')
                     ->where('catid', $head['catid'])
                     ->where('status', 'Active')
                     ->get()
                     ->result();

  $headGroups = array();
  $headLedgerCount = 0;
  $headParticularCount = 0;

  foreach ($groups as $group)
    {
    $ledgers = $this->db->select('*')
                        ->from('sub_atype')
                        ->where('matid', $group->matid)
                        ->where('status', 'Active')
                        ->get()
                        ->result();

    $groupLedgers = array();
    $groupParticularCount = 0;

    foreach ($ledgers as $ledger)
      {
      $particulars = $this->db->select('*')
                              ->from('child_atype')
                              ->where('satid', $ledger->satid)
                              ->where('status', 'Active')
                              ->get()
                              ->result();

      $particularCount = count($particulars);
      $groupParticularCount += $particularCount;
      $headParticularCount += $particularCount;
      $headLedgerCount++;

      $groupLedgers[] = array(
        'ledger' => $ledger,
        'particulars' => $particulars,
        'particular_count' => $particularCount
      );
      }

    $headGroups[] = array(
      'group' => $group,
      'ledgers' => $groupLedgers,
      'ledger_count' => count($groupLedgers),
      'particular_count' => $groupParticularCount
    );
    }

  $groupCount = count($headGroups);
  $totalGroups += $groupCount;
  $totalLedgers += $headLedgerCount;
  $totalParticulars += $headParticularCount;

  $catalog[] = array(
    'head' => $head,
    'groups' => $headGroups,
    'group_count' => $groupCount,
    'ledger_count' => $headLedgerCount,
    'particular_count' => $headParticularCount
  );
  }
?>

<?php $this->load->view('header/header'); ?>
<?php $this->load->view('navbar/navbar'); ?>

<style>
  .coa-modern {
    --coa-bg: linear-gradient(180deg, #f4f7fb 0%, #eef3f9 100%);
    --coa-surface: #ffffff;
    --coa-surface-soft: #f8fafc;
    --coa-border: #dbe5f0;
    --coa-text: #17324d;
    --coa-muted: #5f748b;
    --coa-accent: #0f766e;
    --coa-accent-strong: #115e59;
    --coa-highlight: #dff4ef;
    --coa-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
  }

  .coa-modern.content-wrapper {
    background: var(--coa-bg);
    min-height: calc(100vh - 57px);
  }

  .coa-header {
    margin-bottom: 1.5rem;
  }

  .coa-hero {
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.55);
    border-radius: 28px;
    padding: 2rem;
    color: #fff;
    background:
      radial-gradient(circle at top right, rgba(255, 255, 255, 0.22), transparent 28%),
      linear-gradient(135deg, #123a63 0%, #0f766e 55%, #0d9488 100%);
    box-shadow: var(--coa-shadow);
  }

  .coa-hero::after {
    content: "";
    position: absolute;
    inset: auto -60px -90px auto;
    width: 220px;
    height: 220px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
  }

  .coa-hero__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    margin-bottom: 0.9rem;
    padding: 0.45rem 0.8rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.14);
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
  }

  .coa-hero h1 {
    margin: 0 0 0.65rem;
    font-size: 2.15rem;
    font-weight: 800;
    line-height: 1.1;
  }

  .coa-hero p {
    max-width: 680px;
    margin: 0;
    color: rgba(255, 255, 255, 0.84);
    font-size: 0.98rem;
    line-height: 1.7;
  }

  .coa-hero__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    justify-content: flex-end;
    align-items: flex-start;
    position: relative;
    z-index: 1;
  }

  .coa-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    min-height: 46px;
    padding: 0.75rem 1.05rem;
    border: 0;
    border-radius: 14px;
    font-weight: 700;
    transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
  }

  .coa-btn:hover {
    transform: translateY(-1px);
  }

  .coa-btn--light {
    background: #fff;
    color: var(--coa-text);
    box-shadow: 0 12px 25px rgba(10, 20, 35, 0.12);
  }

  .coa-btn--ghost {
    background: rgba(255, 255, 255, 0.12);
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.2);
  }

  .coa-summary {
    margin-top: 1.5rem;
  }

  .coa-stat {
    height: 100%;
    padding: 1.25rem 1.3rem;
    border: 1px solid var(--coa-border);
    border-radius: 22px;
    background: rgba(255, 255, 255, 0.78);
    box-shadow: var(--coa-shadow);
    backdrop-filter: blur(10px);
  }

  .coa-stat__label {
    color: var(--coa-muted);
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
  }

  .coa-stat__value {
    margin-top: 0.4rem;
    color: var(--coa-text);
    font-size: 1.9rem;
    font-weight: 800;
    line-height: 1;
  }

  .coa-stat__meta {
    margin-top: 0.55rem;
    color: var(--coa-muted);
    font-size: 0.92rem;
  }

  .coa-workspace {
    margin-top: 1.5rem;
    padding: 1.35rem;
    border: 1px solid var(--coa-border);
    border-radius: 28px;
    background: rgba(255, 255, 255, 0.85);
    box-shadow: var(--coa-shadow);
  }

  .coa-toolbar {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.25rem;
  }

  .coa-search {
    position: relative;
    flex: 1 1 320px;
  }

  .coa-search i {
    position: absolute;
    top: 50%;
    left: 1rem;
    transform: translateY(-50%);
    color: #7a8da2;
  }

  .coa-search input {
    width: 100%;
    min-height: 50px;
    padding: 0.9rem 1rem 0.9rem 2.8rem;
    border: 1px solid var(--coa-border);
    border-radius: 16px;
    background: var(--coa-surface-soft);
    color: var(--coa-text);
    box-shadow: none;
  }

  .coa-search input:focus {
    border-color: rgba(15, 118, 110, 0.35);
    box-shadow: 0 0 0 0.2rem rgba(15, 118, 110, 0.08);
    outline: 0;
  }

  .coa-toolbar__meta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    align-items: center;
  }

  .coa-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.6rem 0.9rem;
    border-radius: 999px;
    background: var(--coa-surface-soft);
    color: var(--coa-text);
    font-size: 0.88rem;
    font-weight: 700;
  }

  .coa-grid {
    display: grid;
    gap: 1rem;
  }

  .coa-head-card {
    border: 1px solid var(--coa-border);
    border-radius: 24px;
    background: var(--coa-surface);
    overflow: hidden;
  }

  .coa-head-card__top {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    align-items: center;
    justify-content: space-between;
    padding: 1.35rem 1.45rem;
    background: linear-gradient(180deg, #fbfdff 0%, #f5f9fd 100%);
    border-bottom: 1px solid var(--coa-border);
  }

  .coa-head-card__title {
    margin: 0;
    color: var(--coa-text);
    font-size: 1.15rem;
    font-weight: 800;
  }

  .coa-head-card__subtitle {
    margin-top: 0.2rem;
    color: var(--coa-muted);
    font-size: 0.9rem;
  }

  .coa-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 0.55rem;
  }

  .coa-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.48rem 0.78rem;
    border-radius: 999px;
    background: var(--coa-highlight);
    color: var(--coa-accent-strong);
    font-size: 0.8rem;
    font-weight: 800;
  }

  .coa-group {
    margin: 1rem 1.15rem;
    border: 1px solid var(--coa-border);
    border-radius: 20px;
    background: #fcfdff;
  }

  .coa-group[open] {
    box-shadow: 0 14px 26px rgba(15, 23, 42, 0.05);
  }

  .coa-group > summary,
  .coa-ledger > summary {
    list-style: none;
    cursor: pointer;
  }

  .coa-group > summary::-webkit-details-marker,
  .coa-ledger > summary::-webkit-details-marker {
    display: none;
  }

  .coa-group__summary,
  .coa-ledger__summary {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.85rem;
  }

  .coa-group__summary {
    padding: 1rem 1.15rem;
  }

  .coa-group__title,
  .coa-ledger__title {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    color: var(--coa-text);
  }

  .coa-index {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 12px;
    background: #e9f6f3;
    color: var(--coa-accent-strong);
    font-size: 0.85rem;
    font-weight: 800;
  }

  .coa-title-block strong {
    display: block;
    font-size: 0.98rem;
  }

  .coa-title-block span {
    color: var(--coa-muted);
    font-size: 0.84rem;
  }

  .coa-caret {
    color: var(--coa-muted);
    transition: transform 0.2s ease;
  }

  details[open] > summary .coa-caret {
    transform: rotate(180deg);
  }

  .coa-group__body {
    padding: 0 1.15rem 1.15rem;
  }

  .coa-ledger {
    margin-top: 0.8rem;
    border: 1px solid #e6edf5;
    border-radius: 16px;
    background: #fff;
  }

  .coa-ledger__summary {
    padding: 0.9rem 1rem;
  }

  .coa-ledger__body {
    padding: 0 1rem 1rem 1rem;
  }

  .coa-empty {
    padding: 1rem;
    border: 1px dashed var(--coa-border);
    border-radius: 14px;
    color: var(--coa-muted);
    text-align: center;
    background: var(--coa-surface-soft);
  }

  .coa-list {
    margin: 0;
    padding: 0;
    list-style: none;
    display: grid;
    gap: 0.75rem;
  }

  .coa-item {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 0.9rem 1rem;
    border-radius: 14px;
    background: var(--coa-surface-soft);
    border: 1px solid #edf2f7;
  }

  .coa-item__name {
    color: var(--coa-text);
    font-weight: 700;
  }

  .coa-item__meta {
    color: var(--coa-muted);
    font-size: 0.84rem;
  }

  .coa-note {
    margin-top: 1rem;
    padding: 1rem 1.15rem;
    border-radius: 18px;
    background: linear-gradient(180deg, #f6fbfa 0%, #eef7f5 100%);
    border: 1px solid #dcefeb;
    color: var(--coa-muted);
  }

  .coa-print-header {
    display: none;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #d7e3ee;
  }

  .coa-print-header img {
    max-width: 120px;
    height: auto;
  }

  .coa-print-header h2 {
    margin-bottom: 0.5rem;
    color: var(--coa-text);
    font-size: 1.5rem;
    font-weight: 800;
  }

  @media (max-width: 991.98px) {
    .coa-hero {
      padding: 1.5rem;
    }

    .coa-hero h1 {
      font-size: 1.85rem;
    }

    .coa-hero__actions {
      justify-content: flex-start;
      margin-top: 1rem;
    }
  }

  @media (max-width: 767.98px) {
    .coa-head-card__top,
    .coa-group__summary,
    .coa-ledger__summary,
    .coa-toolbar {
      align-items: flex-start;
    }

    .coa-workspace {
      padding: 1rem;
      border-radius: 22px;
    }

    .coa-group {
      margin: 0.85rem 0;
    }
  }

  @media print {
    .main-header,
    .main-sidebar,
    .content-header,
    .coa-header,
    .coa-summary,
    .coa-toolbar,
    .coa-note,
    .main-footer {
      display: none !important;
    }

    .content-wrapper,
    .content,
    .container,
    .card,
    .card-body,
    .coa-workspace,
    .coa-head-card,
    .coa-group,
    .coa-ledger {
      background: #fff !important;
      box-shadow: none !important;
      border-color: #d7e3ee !important;
    }

    .content-wrapper {
      margin-left: 0 !important;
      padding: 0 !important;
    }

    .coa-workspace {
      padding: 0 !important;
      border: 0 !important;
    }

    .coa-print-header {
      display: flex !important;
      align-items: center;
      gap: 1rem;
    }

    details {
      display: block !important;
    }

    details > summary {
      list-style: none;
    }

    .coa-caret {
      display: none !important;
    }
  }
</style>

<div class="content-wrapper coa-modern">
  <section class="content-header">
    <div class="container">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Chart of Accounts</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>Dashboard">Dashboard</a></li>
            <li class="breadcrumb-item active">Chart of Accounts</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container">
      <div class="coa-header">
        <div class="coa-hero">
          <div class="row align-items-center">
            <div class="col-lg-8">
              <div class="coa-hero__eyebrow">
                <i class="fas fa-sitemap"></i>
                Accounting Structure
              </div>
              <h1>Modernized chart of accounts with a cleaner, faster hierarchy view.</h1>
              <p>
                Review account heads, groups, ledgers, and particulars in one place. The new layout keeps the existing structure intact,
                but makes scanning, printing, and navigating the account tree much easier.
              </p>
            </div>
            <div class="col-lg-4">
              <div class="coa-hero__actions">
                <button type="button" class="coa-btn coa-btn--light" onclick="printDiv('print')">
                  <i class="fas fa-print"></i>
                  Print Chart
                </button>
                <a href="<?php echo base_url(); ?>Dashboard" class="coa-btn coa-btn--ghost">
                  <i class="fas fa-arrow-left"></i>
                  Back to Dashboard
                </a>
              </div>
            </div>
          </div>
        </div>

        <div class="row coa-summary">
          <div class="col-xl-3 col-md-6 mb-3">
            <div class="coa-stat">
              <div class="coa-stat__label">Account Heads</div>
              <div class="coa-stat__value"><?php echo number_format(count($catalog)); ?></div>
              <div class="coa-stat__meta">Top-level accounting categories</div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 mb-3">
            <div class="coa-stat">
              <div class="coa-stat__label">Groups</div>
              <div class="coa-stat__value"><?php echo number_format($totalGroups); ?></div>
              <div class="coa-stat__meta">Major account groupings</div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 mb-3">
            <div class="coa-stat">
              <div class="coa-stat__label">Ledgers</div>
              <div class="coa-stat__value"><?php echo number_format($totalLedgers); ?></div>
              <div class="coa-stat__meta">Structured ledger buckets</div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 mb-3">
            <div class="coa-stat">
              <div class="coa-stat__label">Particulars</div>
              <div class="coa-stat__value"><?php echo number_format($totalParticulars); ?></div>
              <div class="coa-stat__meta">Detailed posting-level items</div>
            </div>
          </div>
        </div>
      </div>

      <div class="coa-workspace">
        <div class="coa-toolbar">
          <div class="coa-search">
            <i class="fas fa-search"></i>
            <input type="search" id="coaSearch" placeholder="Search heads, groups, ledgers, or particulars">
          </div>
          <div class="coa-toolbar__meta">
            <button type="button" class="coa-btn coa-btn--light" id="coaExpandAll">
              <i class="fas fa-expand-alt"></i>
              Expand All
            </button>
            <button type="button" class="coa-btn coa-btn--light" id="coaCollapseAll">
              <i class="fas fa-compress-alt"></i>
              Collapse All
            </button>
            <div class="coa-pill">
              <i class="fas fa-layer-group"></i>
              Groups > Ledgers > Particulars
            </div>
          </div>
        </div>

        <div id="print">
          <div class="coa-print-header">
            <div>
              <?php if (!empty($company->com_logo)) { ?>
              <img src="<?php echo base_url($company->com_logo); ?>" alt="<?php echo html_escape($company->com_name); ?>">
              <?php } ?>
            </div>
            <div>
              <h2><?php echo html_escape($company->com_name); ?></h2>
              <div><?php echo html_escape($company->com_address); ?></div>
              <div><?php echo html_escape($company->com_email); ?> | <?php echo html_escape($company->com_mobile); ?></div>
              <div><strong>Report:</strong> Chart of Accounts</div>
            </div>
          </div>

          <div class="coa-grid" id="coaTree">
            <?php foreach ($catalog as $headIndex => $entry) { ?>
            <article class="coa-head-card" data-search="<?php
              echo html_escape(strtolower($entry['head']['catName'].' '.$entry['head']['catid']));
            ?>">
              <div class="coa-head-card__top">
                <div>
                  <h3 class="coa-head-card__title">
                    <?php echo html_escape($entry['head']['catName']); ?>
                    <span class="text-muted">(<?php echo html_escape($entry['head']['catid']); ?>)</span>
                  </h3>
                  <div class="coa-head-card__subtitle">
                    Structured account map for this head with active groups, ledgers, and particulars.
                  </div>
                </div>
                <div class="coa-badges">
                  <span class="coa-badge"><i class="fas fa-folder-tree"></i> <?php echo $entry['group_count']; ?> groups</span>
                  <span class="coa-badge"><i class="fas fa-book"></i> <?php echo $entry['ledger_count']; ?> ledgers</span>
                  <span class="coa-badge"><i class="fas fa-list-ul"></i> <?php echo $entry['particular_count']; ?> particulars</span>
                </div>
              </div>

              <?php if (!empty($entry['groups'])) { ?>
                <?php foreach ($entry['groups'] as $groupIndex => $groupEntry) { ?>
                <details class="coa-group" <?php echo $headIndex === 0 && $groupIndex === 0 ? 'open' : ''; ?>>
                  <summary class="coa-group__summary">
                    <div class="coa-group__title">
                      <span class="coa-index"><?php echo $groupIndex + 1; ?></span>
                      <div class="coa-title-block">
                        <strong><?php echo html_escape($groupEntry['group']->scaType); ?></strong>
                        <span>Group ID: <?php echo html_escape($groupEntry['group']->matid); ?></span>
                      </div>
                    </div>
                    <div class="coa-badges">
                      <span class="coa-badge"><?php echo $groupEntry['ledger_count']; ?> ledgers</span>
                      <span class="coa-badge"><?php echo $groupEntry['particular_count']; ?> particulars</span>
                      <i class="fas fa-chevron-down coa-caret"></i>
                    </div>
                  </summary>

                  <div class="coa-group__body">
                    <?php if (!empty($groupEntry['ledgers'])) { ?>
                      <?php foreach ($groupEntry['ledgers'] as $ledgerIndex => $ledgerEntry) { ?>
                      <details class="coa-ledger" <?php echo $ledgerEntry['particular_count'] > 0 && $ledgerIndex === 0 ? 'open' : ''; ?>>
                        <summary class="coa-ledger__summary">
                          <div class="coa-ledger__title">
                            <span class="coa-index"><?php echo $ledgerIndex + 1; ?></span>
                            <div class="coa-title-block">
                              <strong><?php echo html_escape($ledgerEntry['ledger']->caType); ?></strong>
                              <span>Ledger ID: <?php echo html_escape($ledgerEntry['ledger']->satid); ?></span>
                            </div>
                          </div>
                          <div class="coa-badges">
                            <span class="coa-badge"><?php echo $ledgerEntry['particular_count']; ?> particulars</span>
                            <i class="fas fa-chevron-down coa-caret"></i>
                          </div>
                        </summary>

                        <div class="coa-ledger__body">
                          <?php if (!empty($ledgerEntry['particulars'])) { ?>
                          <ul class="coa-list">
                            <?php foreach ($ledgerEntry['particulars'] as $particularIndex => $particular) { ?>
                            <li class="coa-item">
                              <div>
                                <div class="coa-item__name">
                                  <?php echo ($particularIndex + 1).'. '.html_escape($particular->cadetails); ?>
                                </div>
                              </div>
                              <div class="coa-item__meta">Particular ID: <?php echo html_escape($particular->caid); ?></div>
                            </li>
                            <?php } ?>
                          </ul>
                          <?php } else { ?>
                          <div class="coa-empty">No particulars have been added under this ledger yet.</div>
                          <?php } ?>
                        </div>
                      </details>
                      <?php } ?>
                    <?php } else { ?>
                    <div class="coa-empty">No active ledgers found under this group.</div>
                    <?php } ?>
                  </div>
                </details>
                <?php } ?>
              <?php } else { ?>
              <div class="p-3">
                <div class="coa-empty">No active groups are configured under this account head.</div>
              </div>
              <?php } ?>
            </article>
            <?php } ?>
          </div>
        </div>

        <div class="coa-note">
          <strong>Reading guide:</strong> each account head contains groups, each group contains ledgers, and each ledger expands to show its particulars.
          Use the search box for quick filtering, then print the page when you need a clean hard copy of the latest account structure.
        </div>
      </div>
    </div>
  </section>
</div>

<?php $this->load->view('footer/footer'); ?>

<script>
  (function () {
    var searchInput = document.getElementById('coaSearch');
    var headCards = document.querySelectorAll('.coa-head-card');
    var detailsItems = document.querySelectorAll('#coaTree details');
    var expandAllBtn = document.getElementById('coaExpandAll');
    var collapseAllBtn = document.getElementById('coaCollapseAll');

    if (searchInput) {
      searchInput.addEventListener('input', function () {
        var query = this.value.toLowerCase().trim();

        headCards.forEach(function (card) {
          var text = card.textContent.toLowerCase();
          var matched = query === '' || text.indexOf(query) !== -1;
          card.style.display = matched ? '' : 'none';

          if (matched && query !== '') {
            card.querySelectorAll('details').forEach(function (item) {
              item.open = true;
            });
          }
        });
      });
    }

    if (expandAllBtn) {
      expandAllBtn.addEventListener('click', function () {
        detailsItems.forEach(function (item) {
          item.open = true;
        });
      });
    }

    if (collapseAllBtn) {
      collapseAllBtn.addEventListener('click', function () {
        detailsItems.forEach(function (item) {
          item.open = false;
        });
      });
    }
  })();
</script>
