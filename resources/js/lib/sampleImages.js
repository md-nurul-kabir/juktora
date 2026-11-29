const unsplash = (id) => `https://images.unsplash.com/${id}?auto=format&fit=crop&w=900&q=80`

const images = {
  tshirt: unsplash('photo-1581655353564-df123a1eb820'),
  polo: unsplash('photo-1770058436726-55d41e67caf6'),
  sportsTop: unsplash('photo-1517836357463-d25dfeac3438'),
  shorts: unsplash('photo-1591195853828-11db59a44f6b'),
  kids: unsplash('photo-1519238263530-99bdd11df2ea'),
  hoodie: unsplash('photo-1556821840-3a63f95609a7'),
  denimJacket: unsplash('photo-1591213954196-2d0ccb3f8d4c'),
  denim: unsplash('photo-1542272604-787c3835535d'),
  shirt: unsplash('photo-1598033129183-c4f50c736f10'),
  workwear: 'https://expertowears.com/wp-content/uploads/2024/07/CMT-clothing-Manufacturing-process--1024x683.webp',
  sleepwear: unsplash('photo-1578681994506-b8f463449011'),
  dress: unsplash('photo-1595777457583-95e059d581b8'),
  factory: 'https://textilefocus.com/wp-content/uploads/2023/04/Garments-worker-on-the-floor.jpg',
  fabric: 'https://www.fitexgroup.com/upload/medialibrary/426/4wvhq2cvoflo6klj47ze6iet3mfwevo4.jpg',
  profile: unsplash('photo-1500648767791-00dcc994a43e'),
}

function productImage(subject = '') {
  const name = subject.toLowerCase()
  if (/polo|pique/.test(name)) return images.polo
  if (/t.?shirt|tee|jersey/.test(name)) return images.tshirt
  if (/training|performance|activewear|sport/.test(name)) return images.sportsTop
  if (/short/.test(name)) return images.shorts
  if (/children|kids|child/.test(name)) return images.kids
  if (/hoodie|fleece/.test(name)) return images.hoodie
  if (/denim jacket|jean jacket/.test(name)) return images.denimJacket
  if (/denim|jean|trouser|pant/.test(name)) return images.denim
  if (/workwear|uniform/.test(name)) return images.workwear
  if (/sleepwear|sleep|pajama/.test(name)) return images.sleepwear
  if (/dress/.test(name)) return images.dress
  if (/shirt|overshirt|woven/.test(name)) return images.shirt
  return images.tshirt
}

function postImage(subject = '') {
  const title = subject.toLowerCase()
  if (/fabric|textile|material|yarn/.test(title)) return images.fabric
  if (/factory|supplier|manufacturer|selection/.test(title)) return images.factory
  if (/sample|review|measurement|specification/.test(title)) return images.shirt
  if (/inspection|quality/.test(title)) return images.workwear
  if (/shipment|shipping|calendar|planning|brief|sourcing/.test(title)) return images.factory
  return images.fabric
}

export function sampleImageUrl(type, subject = '') {
  if (type === 'product') return productImage(subject)
  if (type === 'post') return postImage(subject)
  if (type === 'profile') return images.profile
  if (type === 'client') return images.fabric
  if (/polo|pique|t.?shirt|tee|hoodie|dress|denim|trouser|pant|short|uniform|workwear|shirt/i.test(subject)) return productImage(subject)
  if (/fabric|textile|yarn|knit|sweater/i.test(subject)) return images.fabric
  return images.factory
}
