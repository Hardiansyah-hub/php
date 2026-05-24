<?php
$mahasiswa = [
['nama'=>"William",'prodi'=>"Sistem Informasi",'tahun_masuk'=>2023],
['nama'=>"Jane",'prodi'=>"Sistem Informasi",'tahun_masuk'=>2023],
['nama'=>"Jack",'prodi'=>"Sistem Informasi",'tahun_masuk'=>2023],
['nama'=>"Bill",'prodi'=>"Sistem Informasi",'tahun_masuk'=>2023]
];

for($i=0;$i<=3;$i++){
    echo $mahasiswa[$i]['nama'];
    echo "<br>";
}