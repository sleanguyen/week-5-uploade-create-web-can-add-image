<?php if (isset($error)): ?>
    <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php else: ?>
    <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%; text-align: center;">
        <thead style="background-color: #ecf0f1;">
            <tr>
                <th width="300">Joke Text</th>
                <th width="150">Date</th>
                <th width="150">Image</th>
                <th width="100">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($jokes as $joke): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?php
                        $display_date = '';
                        if (!empty($joke['jokedate'])) {
                            $display_date = date("D d M Y", strtotime($joke['jokedate']));
                        }
                        ?>
                        <?= htmlspecialchars($display_date, ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?php if (!empty($joke['image'])): ?>
                            <img src="images/<?= htmlspecialchars($joke['image'], ENT_QUOTES, 'UTF-8') ?>"
                                 alt="joke image"
                                 height="100"
                                 style="border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
                        <?php else: ?>
                            <em>(No image)</em>
                        <?php endif; ?>
                    </td>

                    <td>
                        <form action="deletejoke.php" method="post" style="margin: 0;">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($joke['id'], ENT_QUOTES, 'UTF-8') ?>">
                            <input type="submit" value="Delete"
                                  
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
