# Royal Travel Guide Photos — মূল repo

Rafin Tours (https://www.rafintours.com) places ও hotels-এর ছবির
asset library, Royal Travel Guide প্লাগইনের জন্য।

**এটি মূল (index) repo।** এখানে ছবি থাকবে না, থাকবে সব বিভাগের
মিলিত manifest (`manifest.json` / `manifest.csv`) আর নিয়মকানুন।
প্লাগইন এই repo-র manifest পড়েই জানবে কোন ছবি কোন repo-তে আছে।

## বিভাগ অনুযায়ী ছবির repo (১০টা)

ছবি থাকবে বিভাগ অনুযায়ী আলাদা repo-তে, একই organization-এ:

- `Royal-Travel-Guide-Photos-Dhaka-Place` — ঢাকা বিভাগের places
- `Royal-Travel-Guide-Photos-Dhaka-Hotel` — ঢাকা বিভাগের hotels
- `Royal-Travel-Guide-Photos-Chattogram-Place` — চট্টগ্রাম বিভাগের places
- `Royal-Travel-Guide-Photos-Chattogram-Hotel` — চট্টগ্রাম বিভাগের hotels
- `Royal-Travel-Guide-Photos-Khulna` — খুলনা বিভাগ
- `Royal-Travel-Guide-Photos-Rajshahi` — রাজশাহী বিভাগ
- `Royal-Travel-Guide-Photos-Barishal` — বরিশাল বিভাগ
- `Royal-Travel-Guide-Photos-Sylhet` — সিলেট বিভাগ
- `Royal-Travel-Guide-Photos-Rangpur` — রংপুর বিভাগ
- `Royal-Travel-Guide-Photos-Mymensingh` — ময়মনসিংহ বিভাগ

কোনো বিভাগে ৫০০টার বেশি place/hotel হলে সেই বিভাগ place ও hotel
অনুযায়ী দুই repo-তে ভাগ হবে, যেমন
`Royal-Travel-Guide-Photos-Dhaka-Place` ও
`Royal-Travel-Guide-Photos-Dhaka-Hotel`।
ঢাকা (places-ই ৫০২টা) ও চট্টগ্রাম (places ৪১৬টা, hotels যোগ হলে
৫০০ ছাড়ানোর সম্ভাবনা) শুরু থেকেই এভাবে ভাগ করা হতে পারে,
যাতে পরে ছবি সরাতে গিয়ে URL না বদলায়।

## বিভাগের repo-র ভেতরের গঠন

প্রতিটা place/hotel-এর ছবি থাকবে তার নিজের নামের (slug) ফোল্ডারে:

```
places/patuartek-sea-beach/01-a1b2c3-1200.webp
places/patuartek-sea-beach/01-a1b2c3-600.webp
hotels/sayeman-beach-resort/01-d4e5f6-1200.webp
hotels/sayeman-beach-resort/01-d4e5f6-600.webp
manifest.csv
manifest.json
```

- বড় ছবি: সবচেয়ে বড় দিক সর্বোচ্চ 1200px, WebP optimize করা —
  detail page-এর gallery-র জন্য। আসল ছবি 1200px-এর বেশি হলে
  অনুপাত ঠিক রেখে ছোট করে নেওয়া হবে, ছোট ছবি বড় করা হবে না।
- Thumbnail: সবচেয়ে বড় দিক সর্বোচ্চ 600px, WebP — listing/card-এর জন্য
- ফাইলের নামে ছোট hash; ছবি বদলালে overwrite নয়, নতুন hash-এ নতুন ফাইল
- প্রতিটা বিভাগের repo-তে নিজের manifest থাকবে, আর এই মূল repo-তে
  থাকবে সব বিভাগের মিলিত manifest

## ওয়েবসাইটে ব্যবহার

jsDelivr CDN দিয়ে, বিভাগের repo-র নামসহ:

```
https://cdn.jsdelivr.net/gh/Royal-Technologies/Royal-Travel-Guide-Photos-Chattogram-Place@main/places/patuartek-sea-beach/01-a1b2c3-1200.webp
```

## প্লাগইনে ও অন্য কোথাও ব্যবহার

ছবির URL প্লাগইনে, অন্য ওয়েবসাইটে, অ্যাপে বা সোশ্যাল শেয়ারে
(og:image) সরাসরি ব্যবহার করা যাবে।

তবে প্লাগইনের ডাটাবেসে পুরো URL না রেখে শুধু repo-র নাম আর
relative path রাখতে হবে, যেমন:

```
repo: Royal-Travel-Guide-Photos-Chattogram-Place
path: places/patuartek-sea-beach/01-a1b2c3-1200.webp
```

URL বানানো হবে একটাই জায়গা থেকে (base URL setting/filter দিয়ে)।
তাহলে পরে CDN বা domain বদলালেও (যেমন images.rafintours.com)
ডাটাবেসের হাজার হাজার URL বদলাতে হবে না।

## নিয়ম

- একটা বিভাগের repo-তে ৫০০টার বেশি entry নয়
  (আকার ~৫৮৬ MB-এর মধ্যে রাখতে), বেশি হলে
  `<বিভাগ>-Place` ও `<বিভাগ>-Hotel` repo-তে ভাগ
- এক commit-এ সর্বোচ্চ ~৫০০ ফাইল
- Git LFS নয়
- প্রতিটা ছবির source ও license manifest-এ থাকবে
- আসল ছবির backup GitHub-এর বাইরে রাখা হয়
