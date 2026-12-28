# Prompts for the client result pictures

Ten sample clients, four pictures each: month 0, 3, 6 and 12. The records are in `results.php`.

## How to use

1. Generate **month 0** first. Regenerate it until you like the person.
2. Attach the month 0 picture as the reference and run the **month 3** prompt. Do the same for months 6 and 12.
   Always attach month 0, not the previous month, so the face does not drift.
3. Use a square picture, 2048 x 2048. The card crops it to 3:4 on phones and 4:3 on desktop.
4. Save each picture as WebP, 1600 x 1600, with the path shown above its prompt.

Convert a PNG: `cwebp -q 82 -resize 1600 1600 input.png -o month-00.webp`

## Clean the background of a finished picture

The background of every picture is zinc-100, `#F4F4F5`. If a picture has a window, a wall or another object behind the
person, attach it and run this prompt. Run it once for each month, always on the original picture.

```text
Edit the attached picture. Remove the window, window frame and every other object behind the person. Replace the whole background with one flat, solid, very light neutral gray, hex #F4F4F5, the same color from edge to edge, with no gradient, texture, shadow, vignette, wall lines or corners. Do not change the person in any way: keep the same hair, hair density, visible scalp, ears, neck, skin tone, clothes, position, size, crop and light on the person. The hair and scalp must match the original picture strand for strand. Keep the fine flyaway hairs along the outline of the head, with clean natural edges and no halo, blur or leftover color from the old background. Square 1:1 picture, same framing as the original. No text, logo or watermark.
```

---

## RST-001: Thinning at the Crown

Male, 34. Hair Regrowth Treatment. Office worker who noticed the thin spot in a photo from behind.

**Month 0**: `public/images/results/rst-001-crown/month-00.webp`

```text
Realistic photo of a 34-year-old Malay man with short black hair and tan skin, wearing a plain navy T-shirt. Seen from behind and slightly above, head tilted forward so the crown faces the camera. Studio photo on a flat, solid, very light neutral gray background, hex #F4F4F5, the same color from edge to edge, with no objects, furniture, windows, wall lines, gradient or shadow behind the person. Soft, even light from the front. The hair shows a round thinning patch about 7 cm wide at the crown, with scalp clearly visible through sparse, fine hairs. Natural color, real skin texture with pores and small imperfections, sharp focus on the hair and individual strands. Square 1:1 picture. Keep the head and the thinning area inside the central 70% of the frame, with empty background around it. A fictional adult who does not look like any known person. No text, logo, watermark, collage or split screen.
```

**Month 3**: `public/images/results/rst-001-crown/month-03.webp`

```text
Edit the attached picture to show the same person 3 months later. Change only the hair: the patch is almost the same size, with a few short, fine new hairs and slightly less shine on the scalp. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 6**: `public/images/results/rst-001-crown/month-06.webp`

```text
Edit the attached picture to show the same person 6 months later. Change only the hair: the patch is about half as visible, with many fine new hairs crossing it and scalp showing only in the middle. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 12**: `public/images/results/rst-001-crown/month-12.webp`

```text
Edit the attached picture to show the same person 12 months later. Change only the hair: the crown is well covered with thicker dark hair that follows the natural whorl, and only a faint trace of scalp shows at its center. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

---

## RST-002: Receding Hairline

Male, 29. Hair Regrowth Treatment. Young professional whose hairline moved back in his late twenties.

**Month 0**: `public/images/results/rst-002-hairline/month-00.webp`

```text
Realistic photo of a 29-year-old Malaysian Chinese man with straight black hair pushed back off his forehead, wearing a white crew-neck T-shirt. Straight-on front view from the chest up, chin slightly down, one hand holding his hair back. Studio photo on a flat, solid, very light neutral gray background, hex #F4F4F5, the same color from edge to edge, with no objects, furniture, windows, wall lines, gradient or shadow behind the person. Soft, even light from the front. The hair shows a receding M-shaped hairline with a high forehead and sparse, fine hairs along the front edge. Natural color, real skin texture with pores and small imperfections, sharp focus on the hair and individual strands. Square 1:1 picture. Keep the head and the thinning area inside the central 70% of the frame, with empty background around it. A fictional adult who does not look like any known person. No text, logo, watermark, collage or split screen.
```

**Month 3**: `public/images/results/rst-002-hairline/month-03.webp`

```text
Edit the attached picture to show the same person 3 months later. Change only the hair: the hairline is in the same place, with a light fuzz of short new hairs along the front edge. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 6**: `public/images/results/rst-002-hairline/month-06.webp`

```text
Edit the attached picture to show the same person 6 months later. Change only the hair: the front edge is visibly denser and the M shape is softer, with fine hairs filling the corners. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 12**: `public/images/results/rst-002-hairline/month-12.webp`

```text
Edit the attached picture to show the same person 12 months later. Change only the hair: the front edge is fuller and darker and sits slightly lower, with a natural, slightly uneven line and a mild M shape still there. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

---

## RST-003: Overall Thinning

Female, 46. PRP Hair Treatment. Mother of three whose hair slowly lost volume over several years.

**Month 0**: `public/images/results/rst-003-overall/month-00.webp`

```text
Realistic photo of a 46-year-old Malay woman with shoulder-length dark brown hair worn down and light tan skin, wearing a beige linen blouse. High three-quarter view looking down at the top of her head, face partly visible and looking down. Studio photo on a flat, solid, very light neutral gray background, hex #F4F4F5, the same color from edge to edge, with no objects, furniture, windows, wall lines, gradient or shadow behind the person. Soft, even light from the front. The hair shows thin, flat hair across the whole top of the head, with scalp visible between the strands. Natural color, real skin texture with pores and small imperfections, sharp focus on the hair and individual strands. Square 1:1 picture. Keep the head and the thinning area inside the central 70% of the frame, with empty background around it. A fictional adult who does not look like any known person. No text, logo, watermark, collage or split screen.
```

**Month 3**: `public/images/results/rst-003-overall/month-03.webp`

```text
Edit the attached picture to show the same person 3 months later. Change only the hair: the hair looks nearly the same, with a little less scalp showing and some short new hairs standing up. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 6**: `public/images/results/rst-003-overall/month-06.webp`

```text
Edit the attached picture to show the same person 6 months later. Change only the hair: the top has more body and noticeably less scalp showing between the strands. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 12**: `public/images/results/rst-003-overall/month-12.webp`

```text
Edit the attached picture to show the same person 12 months later. Change only the hair: the top looks full and soft with natural volume at the roots, and scalp shows only along the parting. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

---

## RST-004: Thinning at the Temples

Male, 26. Hair Regrowth Treatment. Fresh graduate who kept hiding his temples under a cap.

**Month 0**: `public/images/results/rst-004-temples/month-00.webp`

```text
Realistic photo of a 26-year-old Malaysian Indian man with short wavy black hair, brown skin and light stubble, wearing an olive T-shirt. Three-quarter view of the left side of his face, hair brushed back from the temple. Studio photo on a flat, solid, very light neutral gray background, hex #F4F4F5, the same color from edge to edge, with no objects, furniture, windows, wall lines, gradient or shadow behind the person. Soft, even light from the front. The hair shows a deep, sparse recession at the temple, with bare skin and only a few wispy hairs. Natural color, real skin texture with pores and small imperfections, sharp focus on the hair and individual strands. Square 1:1 picture. Keep the head and the thinning area inside the central 70% of the frame, with empty background around it. A fictional adult who does not look like any known person. No text, logo, watermark, collage or split screen.
```

**Month 3**: `public/images/results/rst-004-temples/month-03.webp`

```text
Edit the attached picture to show the same person 3 months later. Change only the hair: the recession is the same depth, with tiny fine hairs starting to show on the bare skin. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 6**: `public/images/results/rst-004-temples/month-06.webp`

```text
Edit the attached picture to show the same person 6 months later. Change only the hair: the temple is partly filled with short, soft hairs and the edge is less sharp. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 12**: `public/images/results/rst-004-temples/month-12.webp`

```text
Edit the attached picture to show the same person 12 months later. Change only the hair: the temple is filled with dense short wavy hair that blends into the sides, with a slight natural curve left. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

---

## RST-005: Widening Parting

Female, 38. Hair Regrowth Treatment. Teacher who saw her parting get wider each year.

**Month 0**: `public/images/results/rst-005-parting/month-00.webp`

```text
Realistic photo of a 38-year-old Malaysian Chinese woman with long straight black hair in a middle parting and fair skin, wearing a pale blue shirt. View from above and in front, head bowed so the full parting runs vertically through the middle of the picture. Studio photo on a flat, solid, very light neutral gray background, hex #F4F4F5, the same color from edge to edge, with no objects, furniture, windows, wall lines, gradient or shadow behind the person. Soft, even light from the front. The hair shows a wide middle parting, about 2 cm at its widest, with pale scalp and thin hair on both sides. Natural color, real skin texture with pores and small imperfections, sharp focus on the hair and individual strands. Square 1:1 picture. Keep the head and the thinning area inside the central 70% of the frame, with empty background around it. A fictional adult who does not look like any known person. No text, logo, watermark, collage or split screen.
```

**Month 3**: `public/images/results/rst-005-parting/month-03.webp`

```text
Edit the attached picture to show the same person 3 months later. Change only the hair: the parting is only slightly narrower, with short new hairs along both edges. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 6**: `public/images/results/rst-005-parting/month-06.webp`

```text
Edit the attached picture to show the same person 6 months later. Change only the hair: the parting is about half as wide, with denser hair on both sides. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 12**: `public/images/results/rst-005-parting/month-12.webp`

```text
Edit the attached picture to show the same person 12 months later. Change only the hair: the parting is a thin, neat line with full, healthy hair on both sides. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

---

## RST-006: Advanced Hair Loss

Male, 49. Sapphire FUE Hair Transplant. Business owner who chose a transplant after years of shaving his head.

**Month 0**: `public/images/results/rst-006-transplant/month-00.webp`

```text
Realistic photo of a 49-year-old Malay man with short black hair going gray at the sides, tan skin and a trimmed goatee, wearing a charcoal polo shirt. Front three-quarter view, slightly from above, head tipped forward. Studio photo on a flat, solid, very light neutral gray background, hex #F4F4F5, the same color from edge to edge, with no objects, furniture, windows, wall lines, gradient or shadow behind the person. Soft, even light from the front. The hair shows a bald front and mid-scalp with smooth skin, and hair left only at the sides and back. Natural color, real skin texture with pores and small imperfections, sharp focus on the hair and individual strands. Square 1:1 picture. Keep the head and the thinning area inside the central 70% of the frame, with empty background around it. A fictional adult who does not look like any known person. No text, logo, watermark, collage or split screen.
```

**Month 3**: `public/images/results/rst-006-transplant/month-03.webp`

```text
Edit the attached picture to show the same person 3 months later. Change only the hair: the scalp has healed fully and is still mostly bare, with a faint light pinkness and very sparse short stubble after the normal shedding. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 6**: `public/images/results/rst-006-transplant/month-06.webp`

```text
Edit the attached picture to show the same person 6 months later. Change only the hair: a new hairline is visible, with short, fine hair of medium density over the front and the scalp still showing through. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 12**: `public/images/results/rst-006-transplant/month-12.webp`

```text
Edit the attached picture to show the same person 12 months later. Change only the hair: the front and mid-scalp are covered with short, natural hair with some gray, with a slightly irregular mature hairline and a little less density toward the crown. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

---

## RST-007: Hair Loss After Pregnancy

Female, 31. Hair Mesotherapy. New mother with heavy shedding a few months after giving birth.

**Month 0**: `public/images/results/rst-007-postpartum/month-00.webp`

```text
Realistic photo of a 31-year-old Malaysian Indian woman with long wavy black hair tied back in a low ponytail and brown skin, wearing a mustard cotton top. Front three-quarter view from the shoulders up, hair pulled back from the hairline. Studio photo on a flat, solid, very light neutral gray background, hex #F4F4F5, the same color from edge to edge, with no objects, furniture, windows, wall lines, gradient or shadow behind the person. Soft, even light from the front. The hair shows sparse patches along the front hairline and temples, with skin visible through thin hair. Natural color, real skin texture with pores and small imperfections, sharp focus on the hair and individual strands. Square 1:1 picture. Keep the head and the thinning area inside the central 70% of the frame, with empty background around it. A fictional adult who does not look like any known person. No text, logo, watermark, collage or split screen.
```

**Month 3**: `public/images/results/rst-007-postpartum/month-03.webp`

```text
Edit the attached picture to show the same person 3 months later. Change only the hair: many short, fluffy baby hairs stand up along the hairline, and the sparse patches are still visible. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 6**: `public/images/results/rst-007-postpartum/month-06.webp`

```text
Edit the attached picture to show the same person 6 months later. Change only the hair: the baby hairs are 5 to 6 cm long and soften the hairline, with only small sparse areas left. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 12**: `public/images/results/rst-007-postpartum/month-12.webp`

```text
Edit the attached picture to show the same person 12 months later. Change only the hair: the front hairline is full, and the new wavy hairs blend into the ponytail with a few natural flyaways. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

---

## RST-008: Thinning Gray Hair

Male, 61. Low-Level Laser Therapy. Retiree who wanted more cover on top without surgery.

**Month 0**: `public/images/results/rst-008-mature/month-00.webp`

```text
Realistic photo of a 61-year-old Malaysian Chinese man with short salt-and-pepper hair, light tan skin and thin metal glasses, wearing a light checked shirt. Front view from slightly above, head tipped forward to show the top. Studio photo on a flat, solid, very light neutral gray background, hex #F4F4F5, the same color from edge to edge, with no objects, furniture, windows, wall lines, gradient or shadow behind the person. Soft, even light from the front. The hair shows thin gray hair combed over the top, with a lot of scalp showing through. Natural color, real skin texture with pores and small imperfections, sharp focus on the hair and individual strands. Square 1:1 picture. Keep the head and the thinning area inside the central 70% of the frame, with empty background around it. A fictional adult who does not look like any known person. No text, logo, watermark, collage or split screen.
```

**Month 3**: `public/images/results/rst-008-mature/month-03.webp`

```text
Edit the attached picture to show the same person 3 months later. Change only the hair: nearly the same cover, with hair that looks slightly less limp. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 6**: `public/images/results/rst-008-mature/month-06.webp`

```text
Edit the attached picture to show the same person 6 months later. Change only the hair: the hair on top is a little thicker and scalp shows less at the front. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 12**: `public/images/results/rst-008-mature/month-12.webp`

```text
Edit the attached picture to show the same person 12 months later. Change only the hair: modest but clear improvement: thicker salt-and-pepper hair on top, with some scalp still showing under direct light. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

---

## RST-009: Thinning From Tight Hairstyles

Female, 35. PRP Hair Treatment. Flight attendant who wore a tight bun for more than ten years.

**Month 0**: `public/images/results/rst-009-traction/month-00.webp`

```text
Realistic photo of a 35-year-old woman from Sabah with straight dark brown hair in a loose low bun and warm tan skin, wearing a soft gray knit top. Side profile facing left, with the temple and the hairline above the ear in the center. Studio photo on a flat, solid, very light neutral gray background, hex #F4F4F5, the same color from edge to edge, with no objects, furniture, windows, wall lines, gradient or shadow behind the person. Soft, even light from the front. The hair shows a thin band about 2 cm wide along the temple and above the ear, with sparse broken hairs and visible skin. Natural color, real skin texture with pores and small imperfections, sharp focus on the hair and individual strands. Square 1:1 picture. Keep the head and the thinning area inside the central 70% of the frame, with empty background around it. A fictional adult who does not look like any known person. No text, logo, watermark, collage or split screen.
```

**Month 3**: `public/images/results/rst-009-traction/month-03.webp`

```text
Edit the attached picture to show the same person 3 months later. Change only the hair: the skin looks calm, with short fine hairs starting along the band. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 6**: `public/images/results/rst-009-traction/month-06.webp`

```text
Edit the attached picture to show the same person 6 months later. Change only the hair: the band is about half filled with soft hair 3 to 4 cm long. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 12**: `public/images/results/rst-009-traction/month-12.webp`

```text
Edit the attached picture to show the same person 12 months later. Change only the hair: the side hairline is full and soft, with natural fine edges and only slightly lighter density than the hair behind it. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the hair color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

---

## RST-010: Patchy Beard

Male, 32. Beard & Eyebrow Transplant. Groom-to-be who wanted an even beard before his wedding.

**Month 0**: `public/images/results/rst-010-beard/month-00.webp`

```text
Realistic photo of a 32-year-old Malay man with neat short black hair and tan skin, wearing a plain black T-shirt. Three-quarter view of the right side of his face, cheek and jaw in the center, neutral expression. Studio photo on a flat, solid, very light neutral gray background, hex #F4F4F5, the same color from edge to edge, with no objects, furniture, windows, wall lines, gradient or shadow behind the person. Soft, even light from the front. The face shows a patchy short beard with bare gaps on the cheek and along the jaw. Natural color, real skin texture with pores and small imperfections, sharp focus on the hair and individual strands. Square 1:1 picture. Keep the head and the thinning area inside the central 70% of the frame, with empty background around it. A fictional adult who does not look like any known person. No text, logo, watermark, collage or split screen.
```

**Month 3**: `public/images/results/rst-010-beard/month-03.webp`

```text
Edit the attached picture to show the same person 3 months later. Change only the beard: the skin has healed fully and the gaps are still visible, with a little new stubble after the normal shedding. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the beard color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 6**: `public/images/results/rst-010-beard/month-06.webp`

```text
Edit the attached picture to show the same person 6 months later. Change only the beard: the gaps are mostly filled with short, fine beard hair and the density is still uneven. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the beard color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```

**Month 12**: `public/images/results/rst-010-beard/month-12.webp`

```text
Edit the attached picture to show the same person 12 months later. Change only the beard: an even, full short beard with natural direction and a soft cheek line. Keep the same face, age, skin tone, clothes, pose, head angle, camera distance, crop, background and light, so the two pictures line up when placed on top of each other. Keep the beard color and style, with realistic individual strands and natural density. No beauty retouching, text, logo, watermark, collage or split screen.
```
