"""Prices for the Kenya & Tanzania Safari Price Guide and the Great Migration page (25 Dec 2026).

low6   = the live website "From" price (April-May, Mid-range, 6 guests sharing a Land Cruiser).
peak6  = low6 + 8% markup on: USD 140 more per safari/beach lodge night (owner's rates: 160 low, 300 peak)
         + USD 100 more per Masai Mara gate day (ticket is 100 Jan-Jun, 200 Jul-Dec)
         + the higher July-September Tanzania park and concession fees.
Vehicle and guide = USD 270 a day shared by the guests, so per adult per vehicle day:
2 guests = USD 90 more than 6 (same rule as wpcode/divulge-two-guest-prices.php), 4 guests = USD 22.50 more.
City hotel nights (Nairobi, Arusha) get no peak increase. Rounded up to USD 10. ESTIMATES: the quote is final.
"""
import math
# slug: (title, days, low6, lodge nights, mara gate days, tanzania fee increase, vehicle days)
T = {
 '7-day-luxury-mara-river-crossing-safari': ('7 Day Mara River Crossing Safari',7,1620,6,2,0,7),
 'great-migration-photography-safari': ('5 Day Great Migration Photography Safari',5,1700,4,5,0,5),
 '4-day-wildebeest-migration-safari': ('4 Day Serengeti Migration Safari (Kogatende, fly-in)',4,3392,3,0,82.6,4),
 '10-day-kenya-tanzania-safari-masai-mara-serengeti': ('10 Day Masai Mara, Serengeti and Ngorongoro Safari',10,4770,9,3,94.4,10),
 '4-day-naivasha-nakuru-masai-mara-safari': ("4 Day Hell’s Gate, Nakuru and Masai Mara Safari",4,1627,3,1,0,4),
 '7-day-tsavo-watamu-bush-and-beach-safari': ('7 Day Tsavo and Watamu Bush and Beach Safari',7,1610,6,0,0,4),
 'best-of-amboseli-masai-mara-safari': ('6 Day Best of Amboseli and Masai Mara Safari',6,2620,5,1,0,6),
 '7-days-masai-mara-kenya-safari': ('7 Day Amboseli, Nakuru and Masai Mara Safari',7,2711,6,2,0,7),
 '6-day-mara-amboseli-fly-in-safari': ('6 Day Masai Mara and Amboseli Fly-in Safari',6,2830,5,3,0,6),
 '7-day-ol-pejeta-meru-and-samburu-safari': ('7 Day Ol Pejeta, Meru and Samburu Safari',7,2915,6,0,0,7),
 'amboseli-nakuru-masai-mara-safari': ('10 Day Amboseli, Nakuru and Masai Mara Safari',10,3015,7,2,0,10),
 '8-day-great-migration-northern-tanzania': ('8 Day Great Migration Northern Tanzania Safari',8,2526,7,0,94.4,8),
 'northern-tanzania-safari': ('6 Day Northern Tanzania Safari',6,2649,5,0,88.5,6),
 '8-day-midrange-tanzania-safari': ('8 Day Mid-range Tanzania Safari',8,2725,5,0,64.9,8),
 'tanzania-safari-zanzibar-beach-holiday': ('11 Day Tanzania Safari and Zanzibar Beach Holiday',11,3908,9,0,88.5,7),
 '8-days-tanzania-zanzibar-classic-safari-beach': ('8 Day Tanzania and Zanzibar Safari and Beach',8,4275,6,0,82.6,5),
 '7-day-kenya-tanzania-safari-amboseli-ngorongoro': ('7 Day Amboseli, Tarangire and Ngorongoro Safari',7,2540,5,0,11.8,7),
 '12-days-magical-kenya-tanzania-safari': ('12 Day Magical Kenya and Tanzania Safari',12,3895,8,2,64.9,12),
}
def up(x): return int(math.ceil(x/10)*10)
def row(s):
    t,d,low,n,m,tz,v=T[s]
    pk=low+1.08*(140*n+100*m+tz)
    return dict(slug=s,title=t,days=d,low6=low,low4=up(low+22.5*v),low2=up(low+90*v),peak6=up(pk),peak4=up(pk+22.5*v),peak2=up(pk+90*v))
if __name__=='__main__':
    for s in T: print(row(s))
