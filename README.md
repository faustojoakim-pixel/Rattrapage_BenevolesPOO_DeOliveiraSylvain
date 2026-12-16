# Rattrapage_BenevolesPOO_DeOliveiraSylvain

##Questions
1 - Dans votre projet, quelles classes héritent d’autres classes, et qu’est-ce que cet héritage vous a évité d’écrire ?

Dans le projet la classe ViewHome hérite de View, ModelBenevole hérite de Model et ControllerHome hérite de Controller.
ModelBenevole n'a pas besoin de constructeur car la connexion PDO vient de Model.
ViewHome n'a pas besoin des fonctions displayHeader, displayFooter et displayAll pour afficher la page.
ControllerHome n'a pas besoin de constructeur ni de render ou de setters/getters.

2-- Lorsque render() appelle displayAll(), c’est le displayMain() de ViewHome qui s’exécute, et non celui de View. Pourquoi ? Comment s’appelle ce mécanisme ?

ViewHome redéfinit la méthode displayMain() de View. Dans displayAll(), $this est l'objet réellement créé, dans ce cas de figure ViewHome. PHP cherche donc d'abord la méthode displayMain() dans ce dernier. Ce mécanisme s'appelle le « polymorphisme ».

3- Pourquoi hache-t-on un mot de passe plutôt que de le stocker en clair dans la base de données ? 

Si une fuite de données se produit, les mots de passe ne sont pas lisibles, car le hachage garde le mot de passe original masqué. Le hachage est à sens unique : on ne peut pas retrouver le mot de passe d'origine à partir du hash. Pour vérifier une connexion, on compare avec password_verify(). De plus, password_hash() ajoute un « sel » aléatoire, ce qui permet à deux mots de passe identiques de ne pas avoir le même hachage.
