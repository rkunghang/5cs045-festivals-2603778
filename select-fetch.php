<?php

require __DIR__ . '/connect.php';

 = 1;

// One record: fetch()
 = ->prepare('SELECT festival_name, days, city_id FROM exam_cities WHERE ItemID = :id');
->bindValue(':id', , PDO::PARAM_INT);
->execute();
 = ->fetch();

if () {
    echo htmlspecialchars(['ItemName']);
}


foreach ( as ) {
    echo htmlspecialchars(['ItemName']) . '<br>';
}
?>