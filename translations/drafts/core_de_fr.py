import re,json
EN={
"/":"African Safaris: Kenya, Tanzania & More | Divulge Adventures || Private African safaris in Kenya, Tanzania, Uganda, Rwanda, Botswana and Namibia: Great Migration, gorilla trekking, Okavango and more. Get a free quote.",
"/destinations/kenya-safari/":"",
"/destinations/tanzania-safari/":"",
"/kenya-national-parks/":"10 Best Parks 10 best parks",
"/tanzania-national-parks/":"12 Best Parks 12 best parks",
"/when-to-go-on-safari/":"6 African Countries",
"/kenya-safari-cost/":"$220 US$220 US$400+",
"/masai-mara-safari-cost/":"7 Honest Prices",
"/serengeti-safari-cost/":"US$82.60 US$59-70.80",
"/best-masai-mara-camps-by-budget/":"3 Tiers",
"/great-migration-month-by-month/":"12-Month 12 months",
"/zanzibar-holidays/":"4 Best Areas the 4 best",
"/winter-sun-safari/":"3 Best Months the 3 best",
"/trip/10-day-kenya-tanzania-safari-masai-mara-serengeti/":"10 Day 10 day 3 nights 3 in USD 4,770",
"/trip/5-days-northern-tanzania-safari/":"5 Day 5 day 3 nights USD 2,195",
"/trip/4-day-budget-kenya-safari-masai-mara-lake-nakuru/":"4 Day 4 day 2 nights USD 880",
"/trip/8-day-great-migration-northern-tanzania/":"8 Day 8 day 3 nights USD 2,526",
}
DE={
"/":("Afrika Safari Kenia & Tansania | Divulge Adventures","Private Safaris in Kenia, Tansania, Uganda, Ruanda, Botswana und Namibia: Große Tierwanderung, Gorillas und Okavango. Kostenloses Angebot anfordern."),
"/destinations/kenya-safari/":("Kenia Safari & Rundreise: Private Touren ab Nairobi","Kenia Safari und Kenia Rundreise ab Nairobi: private Touren in die Masai Mara, nach Amboseli, Nakuru und Samburu mit erfahrenen Guides. Jetzt anfragen."),
"/destinations/tanzania-safari/":("Tansania Safari & Rundreise: Serengeti und Sansibar","Tansania Safari und Rundreise: Serengeti zur Tierwanderung, Ngorongoro-Krater, Tarangire und Badeurlaub auf Sansibar, alles privat. Kostenloses Angebot."),
"/kenya-national-parks/":("Nationalparks Kenia: Die 10 besten Parks für Ihre Safari","Nationalparks in Kenia: unser Guide zu den 10 besten Parks und Reservaten, was Sie sehen, wann Sie reisen und welche Safaris dorthin führen."),
"/tanzania-national-parks/":("Nationalparks Tansania: Die 12 besten Parks für Ihre Safari","Nationalparks in Tansania: unser Guide zu den 12 besten Parks und Reservaten, was Sie sehen, wann Sie reisen und welche Safaris dorthin führen."),
"/when-to-go-on-safari/":("Beste Reisezeit für eine Safari: 6 Länder in Afrika","Beste Reisezeit für eine Safari in Kenia, Tansania, Uganda, Ruanda, Namibia und Botswana: die besten Monate, die Große Tierwanderung und Monatsübersichten."),
"/kenya-safari-cost/":("Kenia Safari Kosten: Ehrliche Preise ab 220 $ pro Tag","Was kostet eine Kenia Safari? Echte Preise pro Person: ca. 220 US$ am Tag in der Gruppe, ab 400 US$ Mittelklasse, plus Parkgebühren und günstige Monate."),
"/masai-mara-safari-cost/":("Masai Mara Safari Kosten: 7 ehrliche Preise nach Budget","Masai Mara Safari Kosten nach Budget und Saison: Parkgebühren, Camp-Preise, Anreise per Straße oder Flug und Beispielbudgets pro Person aus Nairobi."),
"/serengeti-safari-cost/":("Serengeti Safari Kosten: Parkgebühren und Tagespreise","Serengeti Safari Kosten erklärt: Parkeintritt, Konzessionsgebühren pro Nacht und Tagespreise nach Kategorie und Saison für Ihre Tansania Safari."),
"/best-masai-mara-camps-by-budget/":("Masai Mara Camps nach Budget: 3 Kategorien im Vergleich","Masai Mara Camps nach Budget: die besten günstigen Zeltcamps, Mittelklasse- und Luxus-Camps, Preise pro Nacht und was jeweils inklusive ist."),
"/great-migration-month-by-month/":("Große Tierwanderung Monat für Monat: alle 12 Monate","Die Große Tierwanderung Monat für Monat: wo die Herden in allen 12 Monaten sind, wann Flussüberquerungen und Kalbungszeit sind und wie Sie planen."),
"/zanzibar-holidays/":("Sansibar Urlaub: Die 4 besten Orte und die beste Reisezeit","Sansibar Urlaub planen: die 4 besten Gegenden zum Übernachten, die trockensten Monate, Einreise und wie Sie eine kurze Safari in Tansania anhängen."),
"/winter-sun-safari/":("Winter-Safari in Kenia und Tansania: Die 3 besten Monate","Winter-Safari in Kenia oder Tansania: die 3 besten Monate für Sonne, Safari und Strand, mit Flugzeiten, Kosten und Einreiseregeln."),
"/trip/10-day-kenya-tanzania-safari-masai-mara-serengeti/":("10 Tage Masai Mara und Serengeti: Kenia & Tansania Safari","10 Tage Kenia und Tansania Safari: 3 Nächte in der Masai Mara, 3 in der Serengeti, dazu Ngorongoro-Krater und Tarangire. Ab USD 4,770 pro Person."),
"/trip/5-days-northern-tanzania-safari/":("5 Tage Tansania Safari: Manyara, Ngorongoro und Serengeti","5 Tage Tansania Safari: Lake Manyara, Ngorongoro-Krater, 3 Nächte in der Serengeti und Flug nach Sansibar. Ab USD 2,195 pro Person."),
"/trip/4-day-budget-kenya-safari-masai-mara-lake-nakuru/":("Günstige Kenia Safari, 4 Tage: Masai Mara und Lake Nakuru","Günstige Kenia Safari in 4 Tagen: 2 Nächte an der Masai Mara, eine Nacht am Lake Naivasha, Pirschfahrt am Lake Nakuru, inkl. Parkgebühren. Ab USD 880."),
"/trip/8-day-great-migration-northern-tanzania/":("8 Tage Tansania Safari: Große Tierwanderung und Krater","8 Tage Safari in Nordtansania zur Großen Tierwanderung: 3 Nächte in der Serengeti, Ngorongoro-Krater, Tarangire und Lake Eyasi. Ab USD 2,526 pro Person."),
}
FR={
"/":("Safari en Afrique, Kenya et Tanzanie | Divulge Adventures","Safaris privés au Kenya, en Tanzanie, en Ouganda, au Rwanda, au Botswana et en Namibie : Grande Migration, gorilles et Okavango. Demandez un devis gratuit."),
"/destinations/kenya-safari/":("Safari Kenya et circuit : voyages privés depuis Nairobi","Safari Kenya et circuits privés depuis Nairobi : Masai Mara, Amboseli, Nakuru et Samburu avec des guides experts. Demandez votre devis gratuit."),
"/destinations/tanzania-safari/":("Safari Tanzanie et circuit : Serengeti et Zanzibar","Safari Tanzanie et circuits privés : migration dans le Serengeti, cratère du Ngorongoro, Tarangire et extension plage à Zanzibar. Devis gratuit."),
"/kenya-national-parks/":("Parcs nationaux du Kenya : les 10 meilleurs pour un safari","Parcs nationaux du Kenya : notre guide des 10 meilleurs parcs et réserves, ce qu'on y voit, quand partir et les safaris qui les visitent."),
"/tanzania-national-parks/":("Parcs nationaux de Tanzanie : les 12 meilleurs parcs","Parcs nationaux de Tanzanie : notre guide des 12 meilleurs parcs et réserves, ce qu'on y voit, quand partir et les safaris qui les visitent."),
"/when-to-go-on-safari/":("Quand partir en safari : meilleure période dans 6 pays","Quand partir en safari au Kenya, en Tanzanie, en Ouganda, au Rwanda, en Namibie et au Botswana : les meilleurs mois, la Grande Migration, mois par mois."),
"/kenya-safari-cost/":("Prix d'un safari au Kenya : tarifs réels dès 220 $ par jour","Combien coûte un safari au Kenya ? Prix réels par personne : environ 220 $ US par jour en groupe, dès 400 $ US en milieu de gamme, plus les frais de parc."),
"/masai-mara-safari-cost/":("Prix d'un safari au Masai Mara : 7 budgets réels","Prix d'un safari au Masai Mara selon le budget et la saison : droits d'entrée, tarifs des camps, route ou avion et budgets types par personne."),
"/serengeti-safari-cost/":("Prix d'un safari au Serengeti : droits d'entrée et tarifs","Prix d'un safari dans le Serengeti : droits d'entrée du parc, frais de concession par nuit et tarifs journaliers selon la gamme et la saison."),
"/best-masai-mara-camps-by-budget/":("Camps du Masai Mara par budget : 3 gammes comparées","Camps du Masai Mara par budget : les meilleurs camps de tentes économiques, les adresses milieu de gamme et de luxe, prix par nuit et prestations incluses."),
"/great-migration-month-by-month/":("La Grande Migration mois par mois : guide des 12 mois","La Grande Migration mois par mois : où sont les troupeaux sur les 12 mois, quand voir les traversées et les naissances, et comment préparer le safari."),
"/zanzibar-holidays/":("Vacances à Zanzibar : 4 meilleurs quartiers et quand partir","Vacances à Zanzibar : les 4 meilleures zones où loger, les mois les plus secs, formalités d'entrée et comment ajouter un court safari en Tanzanie."),
"/winter-sun-safari/":("Safari au soleil en hiver : les 3 meilleurs mois","Safari d'hiver au Kenya ou en Tanzanie : les 3 meilleurs mois pour le soleil, la brousse et la plage, temps de vol, budget et formalités d'entrée."),
"/trip/10-day-kenya-tanzania-safari-masai-mara-serengeti/":("Safari 10 jours Masai Mara et Serengeti : Kenya et Tanzanie","Safari de 10 jours au Kenya et en Tanzanie : 3 nuits au Masai Mara, 3 au Serengeti, plus le cratère du Ngorongoro et Tarangire. Dès USD 4,770 par adulte."),
"/trip/5-days-northern-tanzania-safari/":("Safari 5 jours en Tanzanie : Manyara, Ngorongoro, Serengeti","Safari de 5 jours en Tanzanie : lac Manyara, cratère du Ngorongoro, 3 nuits dans le Serengeti et vol vers Zanzibar. Dès USD 2,195 par adulte."),
"/trip/4-day-budget-kenya-safari-masai-mara-lake-nakuru/":("Safari Kenya pas cher 4 jours : Masai Mara et lac Nakuru","Safari de 4 jours au Kenya à petit prix : 2 nuits près du Masai Mara, une nuit au lac Naivasha et safari au lac Nakuru, droits de parc inclus. Dès USD 880."),
"/trip/8-day-great-migration-northern-tanzania/":("Safari 8 jours en Tanzanie : Grande Migration et cratère","Safari de 8 jours en Tanzanie du Nord : 3 nuits dans le Serengeti pour la Grande Migration, cratère du Ngorongoro, Tarangire et lac Eyasi. Dès USD 2,526."),
}
bad=0
for name,L in (('DE',DE),('FR',FR)):
  for p,(t,m) in L.items():
    nums=set(re.findall(r'\d[\d,.]*\d|\d',t+' '+m)); ennums=set(re.findall(r'\d[\d,.]*\d|\d',EN[p]))
    miss=nums-ennums
    if len(t)>60 or len(m)>155 or miss: bad+=1; print(name,p,len(t),len(m),miss)
print('issues',bad)
json.dump({'de':DE,'fr':FR},open('/home/claude/divulge-blog/translations/drafts/core_de_fr.json','w'),ensure_ascii=False)
