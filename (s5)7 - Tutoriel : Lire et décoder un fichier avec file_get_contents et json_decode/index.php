<?php
$chemin=__DIR__."/data/articles.json";
if(file_exists($chemin)){
"file_exists";
}
else{
"file_introuvable";
}
$contenu=file_get_contents($chemin);
echo $contenu." <br> ";
$articles=json_decode($contenu,true);
echo $articles[0]["nom"]." <br> ";
echo $articles[1]["prix"]." <br> ";
echo $articles[2]["categorie"]." <br> ";

$chemin2=__DIR__."/data/categories.json";
if(file_exists($chemin2)){
"file_exists";
}
else{
"file_introuvable";
}
$contenu2=file_get_contents($chemin2);
echo $contenu2." <br> ";
$articles2=json_decode($contenu2,true);
echo $articles2[0]["libelle"]." <br> ";
echo $articles2[1]["libelle"]." <br> ";
echo $articles2[2]["libelle"]." <br> ";
