/* Pokhara Cafe — local database layer (GitHub Pages live version).
   Data persists in this browser (localStorage). For shared multi-device
   data, deploy the PHP/MySQL version (setup.php) or connect Supabase. */
(function(global){
'use strict';
var KEY='pokharacafe_db_v2';
var SEED={
 settings:{name:'Pokhara Cafe',tagline:'Specialty coffee · Lakeside, Pokhara',address:'Lakeside Road, Ward 6, Pokhara 33700, Nepal',hours:'Daily 7:00 AM – 10:00 PM',phone:'+977 98XXXXXXXX',email:'hello@pokharacafe.com',adminUser:'admin',adminPass:'admin123'},
 categories:['Hot Coffee','Cold Coffee','Espresso Collection','Tea and Special Drinks','Milkshakes and Refreshments','Bakery and Desserts','Snacks','Main Course and Meals'],
 menu:[
  {id:1,category:'Hot Coffee',name:'Espresso',desc:'Rich single-origin shot, thick crema.',price:150,available:true,featured:false,tag:''},
  {id:2,category:'Hot Coffee',name:'Cappuccino',desc:'Espresso, steamed milk, velvet foam, cocoa dust.',price:280,available:true,featured:true,tag:'Popular'},
  {id:3,category:'Hot Coffee',name:'Cafe Latte',desc:'Silky milk coffee with hand-poured latte art.',price:300,available:true,featured:false,tag:''},
  {id:4,category:'Hot Coffee',name:'Flat White',desc:'Double ristretto under micro-foam.',price:320,available:true,featured:false,tag:''},
  {id:5,category:'Cold Coffee',name:'Iced Americano',desc:'Double espresso over clear ice.',price:250,available:true,featured:false,tag:''},
  {id:6,category:'Cold Coffee',name:'Cold Brew',desc:'Slow-steeped 18 hours, served chilled.',price:320,available:true,featured:true,tag:'House special'},
  {id:7,category:'Espresso Collection',name:'Mocha',desc:'Espresso, Belgian chocolate, steamed milk.',price:340,available:true,featured:false,tag:''},
  {id:8,category:'Espresso Collection',name:'Affogato',desc:'Vanilla gelato drowned in hot espresso.',price:380,available:true,featured:false,tag:''},
  {id:9,category:'Tea and Special Drinks',name:'Masala Tea',desc:'Spiced Nepali milk tea, ginger & cardamom.',price:180,available:true,featured:false,tag:''},
  {id:10,category:'Tea and Special Drinks',name:'Himalayan Herbal Tea',desc:'Local herbs, honey and lemon.',price:220,available:true,featured:false,tag:''},
  {id:11,category:'Milkshakes and Refreshments',name:'Banana Milkshake',desc:'Fresh banana, vanilla ice cream.',price:300,available:true,featured:false,tag:''},
  {id:12,category:'Milkshakes and Refreshments',name:'Virgin Mint Cooler',desc:'Mint, lime, soda — lake-day refreshment.',price:240,available:true,featured:false,tag:''},
  {id:13,category:'Bakery and Desserts',name:'Butter Croissant',desc:'Flaky layers, baked fresh every morning.',price:220,available:true,featured:true,tag:'Fresh daily'},
  {id:14,category:'Bakery and Desserts',name:'Chocolate Cake',desc:'Dark chocolate layer cake, slice.',price:350,available:true,featured:false,tag:''},
  {id:15,category:'Snacks',name:'Veg Sandwich',desc:'Grilled garden vegetables, cheese, house sauce.',price:280,available:true,featured:false,tag:''},
  {id:16,category:'Snacks',name:'Chicken Momo (10 pc)',desc:'Steamed, sesame-tomato achar.',price:320,available:true,featured:false,tag:'Popular'},
  {id:17,category:'Main Course and Meals',name:'Chicken Burger',desc:'Grilled chicken, house sauce, fries.',price:450,available:true,featured:false,tag:''},
  {id:18,category:'Main Course and Meals',name:'Veg Pasta',desc:'Creamy seasonal vegetable pasta.',price:420,available:true,featured:false,tag:''}
 ],
 gallery:[
  {id:1,title:'Morning espresso',tone:'a'},{id:2,title:'Latte art',tone:'b'},{id:3,title:'Fresh croissants',tone:'c'},
  {id:4,title:'Lakeside corner',tone:'d'},{id:5,title:'Cold brew bar',tone:'e'},{id:6,title:'Evening light',tone:'f'}
 ],
 reservations:[],feedback:[],seq:{menu:19,gallery:7}
};
function clone(o){return JSON.parse(JSON.stringify(o));}
function load(storage){
 try{var raw=storage.getItem(KEY);if(raw){var d=JSON.parse(raw);if(d&&d.menu&&d.settings)return d;}}catch(e){}
 var d=clone(SEED);save(storage,d);return d;
}
function save(storage,d){try{storage.setItem(KEY,JSON.stringify(d));}catch(e){}}
function ref(){var s='';var c='ABCDEFGHJKLMNPQRSTUVWXYZ23456789';for(var i=0;i<6;i++)s+=c[Math.floor(Math.random()*c.length)];return 'PC-'+s;}
var api={
 load:load,save:save,SEED:SEED,KEY:KEY,
 addReservation:function(d,r){r.reference=ref();r.status='Pending';r.created=new Date().toISOString();d.reservations.unshift(r);return r;},
 addFeedback:function(d,f){f.created=new Date().toISOString();d.feedback.unshift(f);return f;},
 upsertMenu:function(d,item){if(item.id){for(var i=0;i<d.menu.length;i++)if(d.menu[i].id===item.id){d.menu[i]=item;return item;}}item.id=d.seq.menu++;d.menu.push(item);return item;},
 deleteMenu:function(d,id){d.menu=d.menu.filter(function(m){return m.id!==id;});},
 setReservationStatus:function(d,reference,status){d.reservations.forEach(function(r){if(r.reference===reference)r.status=status;});},
 filterMenu:function(d,q,cat){q=(q||'').toLowerCase();return d.menu.filter(function(m){return(!cat||cat==='All'||m.category===cat)&&(!q||(m.name+' '+m.desc+' '+m.category).toLowerCase().indexOf(q)>-1);});}
};
if(typeof module!=='undefined'&&module.exports)module.exports=api;
global.CafeDB=api;
})(typeof window!=='undefined'?window:globalThis);
