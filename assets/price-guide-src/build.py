"""python3 build.py out.pdf [es|de|fr|it|nl]  (needs weasyprint)"""
import sys,os
from weasyprint import HTML
from prices import T,row
H=os.path.dirname(os.path.abspath(__file__)); f=lambda n:f'{n:,}'
def tbl(sl,first='Safari'):
    r=''.join('<tr><td><a href="https://divulgeadventures.com/trip/{slug}/">{title}</a></td><td class=n>{days}</td>'.format(**x)+''.join(f'<td class=n>{f(x["low%d"%g])}</td>' for g in (2,4,6))+''.join(f'<td class="n p">{f(x["peak%d"%g])}</td>' for g in (2,4,6))+'</tr>' for x in map(row,sl))
    h=''.join(f'<th class=n>{g} pax</th>' for g in (2,4,6)); hp=h.replace('class=n','class="n p"')
    return f'<table class=pr><thead><tr><th rowspan=2>{first}</th><th rowspan=2 class=n>Days</th><th colspan=3 class=c>April – May</th><th colspan=3 class="c p">July – October</th></tr><tr>{h}{hp}</tr></thead><tbody>{r}</tbody></table>'
S=list(T); M,K,Z,C=S[:4],S[4:11],S[11:16],S[16:]
A='https://divulgeadventures.com/safari-proposal-request/'; W='https://wa.me/254706223888?text=Hi%20Divulge%20Adventures%2C%20I%20downloaded%20your%20safari%20price%20guide'
cal=[('January – March','Southern Serengeti and Ndutu','Calving season, peaking in February'),('April – May','Central Serengeti, moving west','Long columns, green plains, lowest prices'),('June','Western Serengeti, Grumeti River','First river crossings'),('July','Northern Serengeti, first herds in the Mara','Mara River crossings begin'),('August – September','Masai Mara and northern Serengeti','Most reliable weeks for crossings'),('October','Masai Mara, starting to move south','Late crossings, fewer vehicles'),('November – December','Eastern and southern Serengeti','Short rains, herds heading south')]
css='''
@page{size:A4;margin:31mm 15mm 21mm;@top-left{content:"Kenya & Tanzania Safari Price Guide 2027";font:7.5pt "DejaVu Sans";color:#666}@top-right{content:"";background:url(logo.png) no-repeat right center;background-size:auto 16mm;width:30mm;height:20mm}
@bottom-left{content:"WhatsApp +254 706 223888  |  bookings@divulgeadventures.com  |  divulgeadventures.com";font:7.5pt "DejaVu Sans";color:#fff;background:#043D0E;width:180.4mm;margin-left:-15mm;padding-left:15mm;height:13mm;margin-top:8mm;vertical-align:middle}@bottom-right{content:counter(page);font:7.5pt "DejaVu Sans";color:#fff;background:#043D0E;margin-right:-15mm;padding-right:15mm;text-align:right;width:30mm;height:13mm;margin-top:8mm;vertical-align:middle}}
@page:first{margin:0 0 13mm;@top-left{content:none}@top-right{content:none;background:none}@bottom-left{margin:0;height:13mm;width:180mm;padding-left:15mm}@bottom-right{margin:0;height:13mm;padding-right:15mm}}
*{box-sizing:border-box}body{font:9.6pt/1.5 "DejaVu Sans";color:#222;margin:0}h1,h2{font-family:"DejaVu Serif";color:#043D0E;margin:0}
.cov img.bg{width:210mm;height:150mm;object-fit:cover;object-position:50% 60%;display:block;border-bottom:3mm solid #C97A3D}.lg{position:absolute;top:12mm;left:15mm;background:#fff;border-radius:4mm;padding:4mm 5mm}.lg img{width:36mm;display:block}
.ct{padding:15mm 17mm 0}.ey{color:#C97A3D;font-weight:bold;letter-spacing:.8px;font-size:9.5pt}.ct h1{font-size:28pt;line-height:1.15;margin:3mm 0 4mm}.ct p{font-size:11pt;margin:0 0 5mm}.sm{font-size:8.6pt!important;color:#555}
h2{font-size:15.5pt;margin:0 0 2mm}h3{font-size:10.5pt;color:#043D0E;margin:4.5mm 0 1.5mm}p{margin:0 0 3mm}.pg{break-before:page}.sec{margin-top:7mm}
table{width:100%;border-collapse:collapse;font-size:8.6pt;break-inside:avoid}th{background:#f6eee7;color:#043D0E;text-align:left;padding:1.7mm 2mm;border-bottom:.5mm solid #C97A3D}thead tr:first-child th[colspan]{border-bottom:.2mm solid #dcc7b4}td{padding:1.8mm 2mm;border-bottom:.2mm solid #ddd}.n{text-align:right;white-space:nowrap}.c{text-align:center}td.p{background:#fbf6f1;font-weight:bold}th.p{background:#efdfd0}td a{color:#043D0E}
.pr{font-size:8.1pt}.pr td,.pr th{padding-left:1.4mm;padding-right:1.4mm}.wide{width:100%;height:46mm;object-fit:cover;display:block}.cap{font-size:7.3pt;color:#666;margin:1mm 0 5mm}.two{display:flex;gap:4mm}.two div{flex:1}.two img{width:100%;height:52mm;object-fit:cover;display:block}
.box{background:#f6eee7;border-left:1.2mm solid #C97A3D;border-radius:1mm;padding:3.5mm 4.5mm;margin:5mm 0 0;font-size:9pt;break-inside:avoid}.box b{color:#043D0E}.box p{margin:0 0 1mm}.unit{font-size:8pt;color:#555;margin:1.8mm 0 0}
.cta{background:#043D0E;color:#fff;border-radius:2mm;padding:6mm 7mm;margin-top:6mm;break-inside:avoid}.cta h2{color:#fff}.last .two img{height:40mm}.last .cap{margin-bottom:3mm}.last .box{padding:2.6mm 4.5mm;margin-top:3mm}.last .cta{padding:4.5mm 6mm;margin-top:4mm}.cta a.bt{display:inline-block;background:#C97A3D;color:#fff;text-decoration:none;font-weight:bold;padding:2.6mm 6mm;border-radius:6mm;margin:2mm 3mm 0 0}'''
unit='<p class=unit>US dollars per adult sharing a double room, Mid-range lodges. Pax = people sharing one private Land Cruiser. Tap any safari to see the full itinerary.</p>'
html=f'''<html lang=en><title>Kenya & Tanzania Safari Price Guide 2027</title><style>{css}</style>
<div class=cov><img class=bg src=cover.jpg><div class=lg><img src=logo.png></div><div class=ct><div class=ey>FREE GUIDE · 2027 EDITION</div><h1>Kenya & Tanzania Safari Price Guide</h1><p>What a private safari costs in low season and in Great Migration season, for 2, 4 and 6 people, on 18 of our Kenya and Tanzania safaris.</p><p class=sm>★★★★★ 4.9/5 on Tripadvisor · Licensed by Kenya’s Tourism Regulatory Authority · Private safaris planned by our team in Nairobi</p></div></div>
<div class=pg><div class=two><div><img src=lion.jpg><div class=cap>Male lion walking across the Masai Mara plains</div></div><div><img src=cheetah.jpg><div class=cap>Cheetah on a fallen tree in the Serengeti</div></div></div>
<h2>1. How safari prices work</h2><p>Every Divulge safari is private: your own 4×4 Land Cruiser with a pop-up roof and your own driver-guide. Three things set the price: the season, the lodge level and how many people share the vehicle.</p>
<h3>Seasons</h3><table><tr><th>Season</th><th>Months</th><th>What to expect</th></tr><tr><td>Low</td><td>April – May</td><td>Long rains, green scenery, quiet parks and the lowest prices</td></tr><tr><td>Mid</td><td>January – March, June, November – December</td><td>Good game viewing; calving in the southern Serengeti from January to March</td></tr><tr><td>Peak</td><td>July – October</td><td>Mara River crossings; lodges cost more and fill first. The Masai Mara gate ticket also doubles from US$100 to US$200 a day on 1 July</td></tr></table>
<h3>Lodge levels</h3><table><tr><th>Level</th><th>What you get</th></tr><tr><td>Mid-range</td><td>Comfortable lodges and tented camps with en-suite rooms and good food</td></tr><tr><td>Luxury</td><td>Smaller, higher-end camps in prime locations</td></tr><tr><td>Premium Luxury</td><td>Top-tier lodges with exceptional service, space and privacy</td></tr></table>
<div class=box><p><b>How to read the prices</b></p>April – May prices for 6 guests are the “From” prices on our website in December 2026. The 2 and 4 guest prices and all July – October prices are estimates based on typical lodge rates and park fees. January to March, June, November and December usually fall between the two. Your written quote shows the exact price for your dates.</div></div>
<div class=pg><img class=wide src=crossing.jpg><div class=cap>Wildebeest crossing the Mara River during the Great Migration</div><h2>2. Great Migration safaris</h2><p>The herds are always somewhere in the Serengeti–Mara ecosystem. For river crossings, plan for July to October, and allow at least three nights near the river. Crossings can never be guaranteed, so more days give you better chances.</p>
{tbl(M)}{unit}
<h3>Where the herds usually are</h3><table><tr><th>Months</th><th>Where</th><th>What you see</th></tr>{''.join(f"<tr><td>{a}</td><td>{b}</td><td>{c}</td></tr>" for a,b,c in cal)}</table></div>
<div class=pg><img class=wide src=leopard.jpg><div class=cap>Leopard resting beside its catch on a tree branch in the Masai Mara</div><h2>3. Kenya safaris</h2><p>The Masai Mara, Amboseli below Kilimanjaro, the Rift Valley lakes, the northern reserves and the coast.</p>{tbl(K)}{unit}
<div class=box><p><b>Travelling as a couple?</b></p>Two people pay for the whole vehicle between them, about US$90 more each per day than in a group of six. With 4 people the difference drops to about US$23 a day. Travelling with friends or family is the simplest way to bring the price down.</div></div>
<div class=pg><img class=wide src=crossing2.jpg><div class=cap>Wildebeest herd crossing the Mara River in the Serengeti</div><h2>4. Tanzania safaris</h2><p>Tarangire, Lake Manyara, the Serengeti and the Ngorongoro Crater, with Zanzibar for a beach finish.</p>{tbl(Z)}
<div class=sec><h2>5. Kenya and Tanzania combined</h2><p>Two countries in one trip. The 10 day Masai Mara, Serengeti and Ngorongoro safari is in the migration table on page 3.</p>{tbl(C)}{unit}</div></div>
<div class="pg last"><h2>Travel with Divulge</h2><p>4×4 Land Cruisers with pop-up roofs, professional local driver-guides and the little extras that make a safari: bush breakfasts, sundowners and tea with a view.</p><div class=two><div><img src=plane.jpg><div class=cap>A Divulge Land Cruiser meeting a fly-in safari flight</div></div><div><img src=tea.jpg><div class=cap>Sundowner tea on safari, with eland grazing behind</div></div></div><img class=wide src=fleet.jpg style="height:36mm"><div class=cap>Divulge Adventures safari vehicles ready for the day</div>
<h2>6. Group savings and how to book</h2><div class=box style="margin-top:2mm"><p><b>Travelling as a group?</b></p><p>• For every 6 paying travellers, the 7th place is free.</p><p>• Travellers can pay separately.</p><p>• Friends can fly in on different flights; the group meets at one point.</p></div>
<div class=box><p><b>Paying for your safari</b></p>A deposit of 30% to 40% confirms your booking, and the balance is due 2 to 4 weeks before you travel. A quote is free.</div>
<div class=cta><h2>Get your exact price</h2>Tell us your dates, group size and lodge level. We send a free day-by-day itinerary with a clear price within 24 hours.<br><a class=bt href="{A}">Get My Free Quote</a><a class=bt href="{W}" style="background:#25D366">WhatsApp +254 706 223888</a></div>
<p class=unit style="margin-top:4mm">Prices are estimates in US dollars and can change with lodge rates, park fees and availability. Your written quote is final.</p></div></html>'''
lang=sys.argv[2] if len(sys.argv)>2 else 'en'
if lang!='en':
    import re
    from i18n import TR,WA
    t=TR[lang]; names={x[0] for x in T.values()}; miss=[]
    def tr(m):
        k=m[1].strip()
        if not k or k in names or re.fullmatch(r'[\d,]+|\d pax|WhatsApp [+\d ]+',k): return m[0]
        if k not in t: miss.append(k); return m[0]
        return '>'+t[k]+'<'
    head,body=html.split('</style>',1); body=re.sub('>([^<]+)<',tr,body); assert not miss,miss
    ti='Kenya & Tanzania Safari Price Guide 2027'; html=head.replace(ti,t[ti]).replace('lang=en','lang='+lang)+'</style>'+body
    html=html.replace('https://divulgeadventures.com/trip/',f'https://divulgeadventures.com/{lang}/trip/').replace('.com/safari-proposal-request/',f'.com/{lang}/safari-proposal-request/')
    html=re.sub(r'text=Hi%20[^"]+','text='+WA[lang],html)
    html=html.replace('.ct h1{font-size:28pt','.ct h1{font-size:25pt').replace('.wide{width:100%;height:46mm','.wide{width:100%;height:42mm').replace('.last .two img{height:40mm}','.last .two img{height:36mm}').replace('height:36mm"','height:32mm"')
HTML(string=html,base_url=H+'/').write_pdf(sys.argv[1],optimize_images=True,jpeg_quality=85,dpi=170)
