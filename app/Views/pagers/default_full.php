<?php if ($pager->hasPages()) : ?>
<nav class="flex items-center justify-center gap-1 mt-6" aria-label="Pagination">
  <?php if ($pager->hasPrevious()) : ?>
    <a href="<?= $pager->getPreviousPage() ?>" class="px-3 py-1 border rounded-xl hover:bg-polsri hover:text-white">&laquo;</a>
  <?php endif ?>

  <?php foreach ($pager->links() as $link): ?>
    <a href="<?= $link['uri'] ?>"
       class="px-3 py-1 rounded-xl <?= $link['active'] ? 'bg-polsri text-white' : 'border hover:border-polsri-600 hover:text-polsri-700' ?>">
       <?= $link['title'] ?>
    </a>
  <?php endforeach ?>

  <?php if ($pager->hasNext()) : ?>
    <a href="<?= $pager->getNextPage() ?>" class="px-3 py-1 border rounded-xl hover:bg-polsri hover:text-white">&raquo;</a>
  <?php endif ?>
</nav>
<?php endif ?>
