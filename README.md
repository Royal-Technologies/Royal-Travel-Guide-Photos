# Royal Travel Guide Photos

Rafin Tours (https://www.rafintours.com) places ও hotels-এর ছবি।
এটি প্রথম shard: প্রথম ৫০০টা place/hotel, প্রতিটার ৬টা ছবি
(৩,০০০ বড় ছবি + ৩,০০০ thumbnail)। পরের shard হবে
`Royal-Travel-Guide-Photos-02`, `-03` … একই organization-এ।

## গঠন

প্রতিটা place/hotel-এর ছবি থাকবে তার নিজের নামের (slug) ফোল্ডারে:

```
places/patuartek-sea-beach/01-a1b2c3-1200.webp
places/patuartek-sea-beach/01-a1b2c3-600.webp
hotels/sayeman-beach-resort/01-d4e5f6-1200.webp
hotels/sayeman-beach-resort/01-d4e5f6-600.webp
manifest.csv
```

- বড় ছবি: সবচেয়ে বড় দিক সর্বোচ্চ 1200px, WebP optimize করা —
  detail page-এর gallery-র জন্য। আসল ছবি 1200px-এর বেশি হলে
  অনুপাত ঠিক রেখে ছোট করে নেওয়া হবে, ছোট ছবি বড় করা হবে না।
- Thumbnail: সবচেয়ে বড় দিক সর্বোচ্চ 600px, WebP — listing/card-এর জন্য
- ফাইলের নামে slug ও ছোট hash; ছবি বদলালে overwrite নয়, নতুন hash-এ নতুন ফাইল

## ওয়েবসাইটে ব্যবহার

jsDelivr CDN দিয়ে:

```
https://cdn.jsdelivr.net/gh/Royal-Technologies/Royal-Travel-Guide-Photos@main/places/patuartek-sea-beach/01-a1b2c3-1200.webp
```

সব ছবির তালিকা, source ও license আছে `manifest.csv`-তে,
আর প্লাগইনের পড়ার জন্য একই তথ্য `manifest.json`-এ।

## প্লাগইনে ও অন্য কোথাও ব্যবহার

এটি Royal Travel Guide প্লাগইনের ছবির asset library। ছবির URL
প্লাগইনে, অন্য ওয়েবসাইটে, অ্যাপে বা সোশ্যাল শেয়ারে (og:image)
সরাসরি ব্যবহার করা যাবে।

তবে প্লাগইনের ডাটাবেসে পুরো URL না রেখে শুধু repo-র নাম আর
relative path রাখতে হবে, যেমন:

```
repo: Royal-Travel-Guide-Photos
path: places/patuartek-sea-beach/01-a1b2c3-1200.webp
```

URL বানানো হবে একটাই জায়গা থেকে (base URL setting/filter দিয়ে)।
তাহলে পরে CDN বা domain বদলালেও (যেমন images.rafintours.com)
ডাটাবেসের হাজার হাজার URL বদলাতে হবে না।

## নিয়ম

- এই repo-তে ৫০০টার বেশি entry নয় (আকার ~৫৮৬ MB-এর মধ্যে রাখতে)
- এক commit-এ সর্বোচ্চ ~৫০০ ফাইল
- Git LFS নয়
- আসল ছবির backup এই repo-র বাইরে রাখা হয়
