// ============================================================
//  LEAFLINE CO. — BLOG DATA FILE
//  ============================================================
//  HOW TO ADD A NEW BLOG POST EVERY WEEK:
//
//  1. Copy the template at the BOTTOM of this file
//  2. Paste it at the TOP of the BLOGS array (inside the [ ])
//  3. Fill in all the fields (title, date, category, content, etc.)
//  4. Save the file — your post will AUTOMATICALLY show on the blog page!
//
//  TIPS:
//  - Keep id numbers unique (just add 1 each time)
//  - Use a free image from https://unsplash.com (right-click → copy image address)
//  - For the content field, write your text between the backticks ``
//  - Use <p> for paragraphs, <h3> for sub-headings, <ul><li> for bullet lists
//  - The newest post (highest id or first in array) shows at the top
// ============================================================

const BLOGS = [
    {
    id: 5,
    title: "Drip Irrigation vs Sprinkler Systems: Which One Is Right for Your Garden?",
    date: "April 20, 2026",
    dateISO: "2026-04-20",
    category: "Irrigation",
    author: "Marcus Chen",
    authorRole: "Irrigation Systems Lead",
    readTime: "6 min read",
    image: "https://images.unsplash.com/photo-1492496913980-501348b61469?w=1200&q=85&fit=crop",
    excerpt: "Choosing between drip irrigation and sprinkler systems can impact your water usage, plant health, and maintenance costs. Here’s a clear breakdown to help you decide the best option for your garden.",
    tags: ["Irrigation", "Drip System", "Sprinklers"],
    content: `
      <p>When installing or upgrading an irrigation system, one of the most important decisions homeowners face is choosing between drip irrigation and sprinkler systems. Both methods serve the same purpose — delivering water to your plants — but they do so in very different ways.</p>

      <h3>How Drip Irrigation Works</h3>
      <p>Drip irrigation delivers water directly to the root zone of plants through a network of tubes and emitters. This method is highly targeted, ensuring minimal water loss through evaporation or runoff.</p>
      <p>It is especially effective for garden beds, shrubs, and plants that require consistent moisture.</p>

      <h3>How Sprinkler Systems Work</h3>
      <p>Sprinkler systems spray water over a large area, mimicking natural rainfall. They are commonly used for lawns and large open spaces where uniform coverage is needed.</p>

      <h3>Water Efficiency Comparison</h3>
      <p>Drip irrigation is significantly more water-efficient because it delivers water precisely where it’s needed. Sprinklers, on the other hand, can lose water due to wind and evaporation.</p>
      <p>For homeowners looking to conserve water, drip systems are often the better choice.</p>

      <h3>Best Use Cases</h3>
      <p>Drip irrigation works best for flower beds, vegetable gardens, and landscaped areas with different plant types. Sprinklers are ideal for grass lawns and large, uniform areas.</p>

      <h3>Installation and Maintenance</h3>
      <p>Drip systems require more detailed planning and installation but need less frequent adjustments. Sprinkler systems are easier to install but may require regular maintenance such as fixing clogged or misaligned heads.</p>

      <h3>Cost Considerations</h3>
      <p>Initial installation costs vary depending on the size of your property. Drip systems may cost more upfront but save money over time due to reduced water usage. Sprinklers are often cheaper initially but may lead to higher water bills.</p>

      <h3>Which One Should You Choose?</h3>
      <p>The right choice depends on your landscape and priorities. Many homeowners benefit from a hybrid system — using drip irrigation for plants and sprinklers for lawns.</p>

      <p>If you're unsure which system is best for your property, our irrigation experts can design a customized solution that balances efficiency, cost, and performance.</p>
    `
  },
{
    id: 4,
    title: "7 Common Irrigation Mistakes That Are Wasting Your Water and Damaging Your Lawn",
    date: "April 10, 2026",
    dateISO: "2026-04-10",
    category: "Irrigation",
    author: "Marcus Chen",
    authorRole: "Irrigation Systems Lead",
    readTime: "6 min read",
    image: "https://images.pexels.com/photos/11573790/pexels-photo-11573790.jpeg",
    excerpt: "Many homeowners unknowingly damage their lawns and waste water due to poor irrigation practices. Discover the most common mistakes and how to fix them for a healthier, more efficient garden.",
    tags: ["Irrigation", "Water Efficiency", "Lawn Care"],
    content: `
      <p>An irrigation system is designed to make lawn care easier — but when used incorrectly, it can do more harm than good. From overwatering to poor scheduling, small mistakes can lead to higher water bills, unhealthy plants, and long-term soil damage.</p>

      <h3>1. Overwatering Your Lawn</h3>
      <p>More water doesn’t always mean healthier plants. Overwatering suffocates roots, encourages fungal growth, and wastes a significant amount of water. Most lawns require far less water than homeowners think.</p>
      <p>Water deeply but less frequently to promote strong root growth.</p>

      <h3>2. Watering at the Wrong Time of Day</h3>
      <p>Running your irrigation system during midday heat leads to rapid evaporation, meaning much of the water never reaches the roots. The best time to water is early morning when temperatures are lower and wind is minimal.</p>

      <h3>3. Ignoring Seasonal Adjustments</h3>
      <p>Using the same watering schedule year-round is inefficient. Plants need less water during cooler months and more during peak summer heat.</p>
      <p>Adjust your system settings based on weather conditions to avoid unnecessary water usage.</p>

      <h3>4. Poor Sprinkler Placement</h3>
      <p>Incorrectly positioned sprinkler heads can result in uneven coverage. Some areas may be overwatered while others remain dry.</p>
      <p>Regularly check and adjust sprinkler alignment to ensure even distribution.</p>

      <h3>5. Not Fixing Leaks Immediately</h3>
      <p>Even small leaks can waste hundreds of gallons of water over time. Signs like soggy patches, reduced pressure, or unusually high water bills often indicate a problem.</p>
      <p>Routine inspections can help detect and fix leaks early.</p>

      <h3>6. Using Outdated Equipment</h3>
      <p>Older irrigation systems lack the efficiency of modern technology. Smart controllers and drip irrigation systems can significantly reduce water waste while improving plant health.</p>

      <h3>7. Watering Without Considering Soil Type</h3>
      <p>Different soil types absorb water differently. Sandy soil drains quickly, while clay soil retains moisture longer. Ignoring this can lead to ineffective watering.</p>
      <p>Understanding your soil helps you create a more efficient irrigation plan.</p>

      <h3>How to Improve Your Irrigation System</h3>
      <p>Upgrading to a smart irrigation system, adjusting schedules seasonally, and performing regular maintenance can drastically improve efficiency. Small changes can lead to healthier plants and lower water bills.</p>

      <p>If you’re unsure whether your irrigation system is operating efficiently, our team offers professional inspections and customized solutions to optimize your watering system.</p>
    `
  },
  // ── POST 3 ────────────────────────────────────────────────
  
  {
    id: 3,
    title: "5 Signs Your Irrigation System Needs an Upgrade",
    date: "April 1, 2026",
    dateISO: "2026-04-01",
    category: "Irrigation",
    author: "Marcus Chen",
    authorRole: "Irrigation Systems Lead",
    readTime: "5 min read",
    image: "https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=1200&q=85&fit=crop",
    excerpt: "Is your irrigation system doing more harm than good? Learn the five warning signs that it's time to upgrade to a smarter, more efficient watering solution for your Portland garden.",
    tags: ["Irrigation", "Water Efficiency", "Maintenance"],
    content: `
      <p>Portland gardens experience a dramatic shift between our wet winters and dry summers — and your irrigation system has to handle all of it. Many homeowners don't realize their system is underperforming until they see dead patches, soaring water bills, or a garden that just never looks quite right. Here are the five clearest signs it's time for an upgrade.</p>

      <h3>1. Your Water Bill Keeps Climbing</h3>
      <p>A sudden spike in your water bill during the summer months is almost always a sign of irrigation inefficiency. Older systems often run on fixed schedules regardless of rainfall, soil moisture, or actual plant needs — wasting hundreds of gallons per week. Smart controllers with weather sensors can reduce water usage by 30–50% compared to traditional timer-based systems.</p>
      <p>If you're watering on the same schedule in June as you are after a week of rain, your system is working against you.</p>

      <h3>2. You Have Dry Patches and Soggy Spots</h3>
      <p>Uneven coverage is one of the most frustrating signs of an aging system. Dry patches appear when heads are clogged, misaligned, or simply don't reach the areas they should. Soggy spots indicate over-spray, broken heads, or poor zone design. Both cause plant stress and can lead to disease or root rot over time.</p>
      <p>A properly designed drip system or updated rotor heads eliminate these dead zones entirely by delivering water directly to the root zone where it's needed.</p>

      <h3>3. Your System Runs During or After Rain</h3>
      <p>If your irrigation system turns on while it's actively raining — or the day after a soaking — it lacks a rain sensor or smart controller. This is pure water waste, and in Portland's wet spring and fall seasons, it can add up fast. Modern weather-based controllers automatically skip watering cycles when rainfall thresholds are met, saving water and keeping plants from being overwatered.</p>

      <h3>4. You Notice Sunken Ground, Soggy Turf, or Mold Near Lines</h3>
      <p>Sunken or soft ground near your irrigation lines is a serious warning sign of underground leaks. Left unaddressed, these leaks waste significant water, erode your soil, and can undermine hardscaping or foundations. Older PVC and poly pipe systems are prone to joint failures and tree root intrusion — issues that drip irrigation systems on more flexible tubing handle far better.</p>

      <h3>5. Your System Is Over 10 Years Old</h3>
      <p>Irrigation technology has changed significantly in the last decade. If your system predates smart controllers, pressure-regulated drip emitters, and weather-sensing technology, you're operating with genuinely outdated equipment. Upgrading doesn't just save water — it reduces plant stress, lowers maintenance costs, and gives you remote control via your phone.</p>

      <h3>What an Upgrade Looks Like</h3>
      <p>A modern irrigation upgrade typically includes a weather-based smart controller, pressure-compensating drip emitters for beds and borders, updated rotor heads for turf areas, and a system audit to eliminate wasteful zones. Most residential upgrades pay for themselves within two to three seasons through reduced water bills alone.</p>
      <p>Our irrigation team offers free system assessments for Portland homeowners. If you're not sure whether your system is working as well as it should, we'll walk your property, check every zone, and give you an honest report — no obligation.</p>
    `
  },

  // ── POST 2 ────────────────────────────────────────────────
  {
    id: 2,
    title: "The Benefits of Native Plants for Portland's Urban Gardens",
    date: "March 22, 2026",
    dateISO: "2026-03-22",
    category: "Native Plants",
    author: "Elena Vasquez",
    authorRole: "Native Plant Specialist",
    readTime: "7 min read",
    image: "https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?w=1200&q=85&fit=crop",
    excerpt: "Discover why Portland landscape designers are turning to native plants — and how swapping even a portion of your garden to native species can dramatically reduce maintenance while supporting local ecosystems.",
    tags: ["Native Plants", "Ecology", "Portland"],
    content: `
      <p>Walk through any established Portland neighborhood and you'll notice a shift: front yards once dominated by thirsty lawns and imported ornamentals are giving way to native ferns, Oregon grape, red flowering currant, and camas meadows. This isn't just a trend. It's a response to what Portland's climate demands and what its ecosystems need.</p>

      <h3>What Exactly Are Native Plants?</h3>
      <p>A native plant is one that evolved in a specific region over thousands of years — developing natural relationships with local soils, rainfall patterns, insects, birds, and other plants. For Portland, that means species from the Pacific Northwest, particularly those adapted to our wet winters, summer drought, and clay-heavy Willamette Valley soils.</p>
      <p>Common Portland native plants include Oregon grape (Mahonia aquifolium), red flowering currant (Ribes sanguineum), Pacific wax myrtle, Western sword fern, blue wild rye, and camas (Camassia quamash). Each plays a specific role in the local ecosystem that non-native ornamentals simply cannot replicate.</p>

      <h3>They Thrive Without Constant Intervention</h3>
      <p>One of the most practical reasons to choose native plants is dramatically reduced maintenance. Plants adapted to Portland's climate don't need supplemental irrigation once established (typically after the first one to two seasons). They've evolved to survive our dry summers on natural rainfall — which means no sprinkler systems, no hose-dragging, and no water bills for outdoor irrigation during summer.</p>
      <p>They also require far less fertilizer. Native plants have co-evolved with Pacific Northwest soils and mycorrhizal fungi networks. Add high-nitrogen fertilizer designed for imported species and you often do more harm than good. Native plants simply don't need it.</p>

      <h3>Supporting Pollinators and Local Wildlife</h3>
      <p>Portland is home to over 80 native bee species — but many of them depend specifically on native plants for pollen and habitat. Non-native ornamentals, however beautiful, often provide little to no nutritional value for native pollinators. Many have been bred specifically to suppress pollen production or have flower structures that native insects can't access.</p>
      <p>By contrast, a single red flowering currant can support dozens of early-season pollinators at a time when little else is blooming. Oregon grape provides critical early spring nectar. Native grasses create habitat for ground-nesting bees. A native plant garden becomes an ecosystem rather than just a collection of ornamental specimens.</p>

      <h3>Resilience Through Portland's Extremes</h3>
      <p>Portland's weather is testing more gardens than ever before. Our summers are getting hotter and drier; our winters bring harder freezes followed by unusual warm spells. Imported plants from milder climates struggle with this volatility. Native species are built for it. They've experienced this variation for millennia — their root systems, dormancy cycles, and water storage mechanisms are calibrated for exactly this environment.</p>

      <h3>How to Start Transitioning</h3>
      <p>You don't need to rip out your entire garden to benefit from native plants. Our typical approach is to start with one or two areas — often a border strip, a shaded corner, or a strip between the sidewalk and street — and establish a native plant community there first. Once you see how little maintenance it requires compared to the rest of your garden, the decision to expand usually makes itself.</p>
      <p>We always begin with a site assessment to understand your soil type, drainage, and sun conditions. The right native plant in the right location will essentially take care of itself. The wrong one — even a native — placed in unsuitable conditions will struggle. Good design is everything.</p>
      <p>Ready to explore a native plant garden for your Portland property? Our team offers free consultations and can walk you through options suited to your specific conditions and aesthetic preferences.</p>
    `
  },

  // ── POST 1 ────────────────────────────────────────────────
  {
    id: 1,
    title: "How to Design a Low-Maintenance Garden That Thrives Year-Round",
    date: "March 15, 2026",
    dateISO: "2026-03-15",
    category: "Garden Design",
    author: "Sarah Mitchell",
    authorRole: "Lead Landscape Designer",
    readTime: "6 min read",
    image: "https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=1200&q=85&fit=crop",
    excerpt: "Discover the key principles behind gardens that look beautiful every season without demanding constant attention — from smart plant selection to soil preparation and structural design.",
    tags: ["Garden Design", "Low Maintenance", "Tips"],
    content: `
      <p>The most common misconception about beautiful gardens is that they require constant effort. In reality, a well-designed garden — one that's thoughtfully planned and properly planted — does most of the work itself. After 18 years designing Portland gardens, the difference between a high-maintenance garden and a low-maintenance one usually comes down to decisions made before a single plant goes in the ground.</p>

      <h3>Start With Soil, Not Plants</h3>
      <p>Portland's native soil is predominantly heavy clay — excellent at retaining moisture but prone to compaction and poor drainage. Most garden failures in the Pacific Northwest trace back to soil that hasn't been properly prepared. Before any planting, we recommend a soil test to understand your pH, nutrient levels, and drainage characteristics. Amending clay soil with organic compost, aged wood chips, or fine bark creates the loose, well-aerated structure that roots need to establish quickly and deeply.</p>
      <p>Deeply established roots are the foundation of a low-maintenance garden. Plants with deep root systems access water and nutrients far below the surface — making them drought-resilient, more disease-resistant, and far less dependent on you. Invest in the soil once and your plants repay you for years.</p>

      <h3>Choose Plants for Year-Round Structure</h3>
      <p>Low-maintenance gardens are designed around a framework of structural plants — evergreens, ornamental grasses, and perennials with strong forms that provide interest even in winter. If your garden only looks good during the bloom season, you're relying on color to do all the work. Structure carries a garden through every season.</p>
      <p>In Portland, excellent structural choices include Western sword ferns, ornamental grasses like Karl Foerster feather reed grass, evergreen Hellebores, and architectural shrubs like Viburnum. These form the backbone of the garden. Seasonal color from bulbs, perennials, and annuals layers on top — but the garden never feels bare without them.</p>

      <h3>Design in Layers</h3>
      <p>Nature doesn't plant in rows. It plants in layers — tall canopy trees, understory shrubs, ground cover, and ground-level plants each occupy different vertical spaces and compete with each other very little. When you design in layers, you naturally suppress weeds (there's no bare soil for them to colonize), create habitat, and ensure that as one layer finishes blooming, another begins.</p>
      <p>A layered planting might start with a Japanese maple or ornamental crabapple at the top, mid-height flowering shrubs below, drifts of perennials at the border, and ground-covering plants like creeping Jenny or Epimedium at the base. Once established, this kind of planting requires only seasonal pruning and an annual mulch application.</p>

      <h3>Mulch Is Your Best Friend</h3>
      <p>A 3-inch layer of quality arborist wood chips around all planted areas is one of the single most effective low-maintenance investments you can make. Mulch suppresses weeds, retains soil moisture (reducing watering frequency dramatically), moderates soil temperature, and gradually improves soil structure as it decomposes. Refreshing your mulch layer once a year is far less work than weeding without it.</p>
      <p>Avoid dyed mulches and fine-shredded bark around tree bases — both can cause problems over time. Aged arborist chips are our preferred choice: free of dyes, cost-effective, and genuinely beneficial to soil biology.</p>

      <h3>Reduce Lawn, Increase Life</h3>
      <p>Lawn is one of the highest-maintenance garden elements you can have — it requires regular mowing, fertilizing, aeration, overseeding, and irrigation to look presentable. Replacing even a portion of your lawn with planted beds, permeable paving, or native meadow grasses dramatically reduces your maintenance load while usually improving the overall appearance of your garden.</p>
      <p>If you love the look and feel of lawn underfoot, keep it — but right-size it for your actual needs. A smaller, well-maintained lawn area surrounded by planted beds almost always looks better than a large expanse of struggling turf.</p>

      <h3>Work With a Professional at the Planning Stage</h3>
      <p>The planning stage is where most of the value in professional landscaping lies. Getting plant choices, spacing, soil preparation, and structural design right from the start saves years of corrections, replacements, and extra maintenance. Our design consultations include a site assessment, soil review, and a detailed plant plan — so every decision is grounded in the specific conditions of your garden, not generic advice.</p>
      <p>Schedule a free consultation to discuss your garden's potential. The most beautiful gardens in Portland didn't happen by accident — they were designed to thrive.</p>
    `
  }

];

// ============================================================
//  TEMPLATE — Copy this to add a new blog post
// ============================================================
/*
  {
    id: 4,                          // ← Change this number (next in sequence)
    title: "Your Blog Post Title Here",
    date: "April 10, 2026",         // ← Today's date
    dateISO: "2026-04-10",          // ← Same date in YYYY-MM-DD format
    category: "Garden Design",      // ← Pick: Garden Design / Native Plants / Irrigation / Maintenance / Hardscaping / Tips
    author: "Your Name",
    authorRole: "Your Job Title",
    readTime: "5 min read",         // ← Estimate: 200 words = ~1 min
    image: "https://images.unsplash.com/photo-XXXXXXXXXXX?w=1200&q=85&fit=crop",  // ← Paste Unsplash image URL here
    excerpt: "A short 1-2 sentence summary of your post. This shows on the blog listing page.",
    tags: ["Tag One", "Tag Two", "Tag Three"],
    content: `
      <p>Your first paragraph here...</p>

      <h3>Section Heading</h3>
      <p>More content here...</p>

      <h3>Another Section</h3>
      <p>More content...</p>

      <ul>
        <li>Bullet point one</li>
        <li>Bullet point two</li>
        <li>Bullet point three</li>
      </ul>

      <p>Closing paragraph...</p>
    `
  },
*/
