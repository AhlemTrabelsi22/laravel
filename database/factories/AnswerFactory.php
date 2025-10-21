<?php

namespace Database\Factories;

use App\Models\Answer;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnswerFactory extends Factory
{
    protected $model = Answer::class;

    private static $realAnswers = [
        // Helpful, detailed answers
        "Great question! From my experience, plastics #1 (PETE) and #2 (HDPE) are almost universally accepted. These include water bottles, milk jugs, and detergent containers. #5 (PP) is becoming more widely accepted too. However, #3, #4, #6, and #7 are rarely recycled in curbside programs. Always check with your local recycling facility as rules vary by location. A quick call or website visit can save you from contaminating your recycling!",
        
        "I've been composting for 5 years and here's what I've learned: Start with a simple bin or even just a pile in your yard. Add browns (dry leaves, cardboard) and greens (food scraps, grass clippings) in roughly equal amounts. Avoid meat, dairy, and oily foods as they attract pests. Turn it every few weeks and keep it moist like a wrung-out sponge. Within 3-6 months, you'll have beautiful compost for your garden!",
        
        "Check with Best Buy - they have an excellent e-waste recycling program. You can drop off up to three items per day for free, including TVs, computers, phones, and cables. Also look for local e-waste collection events, often held by municipalities or environmental organizations. Some phone carriers also take back old devices when you upgrade.",
        
        "I've upcycled dozens of pallets! First, make sure they're heat-treated (look for 'HT' stamp) not chemically treated. Disassemble carefully using a pry bar. Sand thoroughly to avoid splinters. Popular projects: vertical gardens, coffee tables, shelving units, and outdoor benches. Pinterest has tons of inspiration. Start with something simple like a plant stand before tackling furniture.",
        
        "The rule of thumb is: when in doubt, throw it out (of recycling). Contaminated recycling is a huge problem. For pizza boxes, if only the lid is greasy, tear it off and recycle the clean bottom. The greasy top goes in trash or compost if your facility accepts it. Clean containers are crucial - a quick rinse is usually enough.",
        
        "I reduced our household plastic by 80% with these swaps: reusable produce bags for shopping, glass containers for food storage, stainless steel water bottles, cloth napkins instead of paper, bar soap instead of liquid, and bringing my own containers to restaurants. Start with one change at a time so it doesn't feel overwhelming!",
        
        "Honestly, reduction matters most. The waste hierarchy is: Reduce > Reuse > Recycle. Buying less stuff means less resources used and less waste generated, period. Recycling is great but it still uses energy and resources. Focus on refusing single-use items, buying second-hand, and choosing quality over quantity. Composting is excellent if you have space for it.",
        
        "For apartment composting, I highly recommend vermicomposting (worm bins). I've had one for 3 years with zero smell issues. Keep it in a closet or under the sink. Feed the worms vegetable scraps weekly, and they'll produce amazing fertilizer. Bokashi is another good option - it ferments food waste including meat and dairy. Both work great in small spaces!",
        
        "Yes! Old jeans are incredibly versatile. I've made: pot holders (double-layered for heat protection), storage organizers, book covers, tote bags, placemats, and even a pet bed stuffed with old t-shirts. The pockets make great organizers sewn onto fabric boards. Denim is forgiving for beginners because the weave hides imperfect stitching. YouTube has great tutorials!",
        
        "Mix equal parts water and white vinegar in a spray bottle for an excellent all-purpose cleaner. For scrubbing, make a paste with baking soda and water. For glass, use vinegar solution with newspaper instead of paper towels. Add lemon peels to vinegar and let sit for 2 weeks for a nice scent. These actually work - I haven't bought commercial cleaners in years!",
        
        // Shorter, supportive answers
        "I had the same question! Turns out citrus and onions are fine in moderation. Just chop them smaller so they break down faster. The 'too acidic' thing is mostly a myth - your compost will balance out naturally.",
        
        "YES! Second-hand shopping saves items from landfills and reduces demand for new production. Manufacturing new products uses way more resources than transporting/cleaning used ones. Plus you're not supporting fast fashion or planned obsolescence. Keep thrifting!",
        
        "Most cities have battery recycling at hardware stores or municipal drop-off sites. Call2Recycle has drop boxes at many retailers. Never throw batteries in regular trash - they contain heavy metals that contaminate landfills.",
        
        "Check if they're heat-treated (HT stamp) vs. chemically treated (MB stamp). Only use HT pallets for anything involving food or indoor use. MB pallets contain methyl bromide which is toxic.",
        
        "Try Freecycle, Buy Nothing groups on Facebook, or Craigslist free section. Someone might want those chargers! Electronic stores like Best Buy also take them for recycling.",
        
        // Experience-based answers
        "I've been teaching my kids about recycling through games. We made a sorting game with pictures of items and bins. We also do 'trash audits' where we look at what we're throwing away and discuss alternatives. Make it fun, not preachy! Kids love being 'planet helpers.'",
        
        "I started with reusable bags and a water bottle. Then gradually added more swaps as old items wore out. Don't try to change everything overnight - that's overwhelming and expensive. Focus on replacing single-use items you use most frequently.",
        
        "I built my rain barrel from a 55-gallon food-grade drum. Cost about $30 total. Key tips: elevate it on cinder blocks for better water pressure, install an overflow valve, add a screen to keep mosquitoes out, and check local laws first. Mine saves about 30 gallons per rain!",
        
        "For furniture refinishing: 1) Clean thoroughly, 2) Sand with 120-grit then 220-grit sandpaper, 3) Wipe with tack cloth, 4) Apply wood conditioner, 5) Stain or paint, 6) Seal with polyurethane. Take your time with sanding - it's 80% of the work but makes the biggest difference!",
        
        "I use glass jars for everything: pantry storage, drinking glasses, vases, desk organizers, bathroom storage, candle holders, seed starting, and gift packaging. Pro tip: remove labels by soaking in hot soapy water with baking soda. Paint the lids with chalk paint for a cohesive look.",
        
        // Problem-solving answers
        "Broken glass needs special handling. Put it in a sealed cardboard box or wrap in newspaper, label it clearly as 'broken glass,' and check your local waste management rules. Most places don't want it in recycling bins due to safety concerns. Window glass and mirrors often have coatings that contaminate glass recycling.",
        
        "For glass bottle cutting, I use the score-and-break method with a bottle cutter (about $25). Score evenly around the bottle, then alternate hot and cold water along the score line until it breaks. Sand edges with progressively finer sandpaper (80, 120, 220 grit) then use a flame to smooth. Always wear safety glasses!",
        
        "Create a simple one-page guide with photos showing what goes in which bin. Post it in common areas. Maybe organize a community meeting with a waste management representative. People often want to recycle correctly but genuinely don't know how. Education beats judgment every time!",
        
        "Meal planning is KEY for reducing food waste. I spend 30 minutes on Sundays planning meals and making a precise shopping list. Store produce properly - some fruits in fridge, some on counter. Use the 'first in, first out' method. Freeze things before they go bad. Cook 'kitchen sink' meals using random leftovers.",
        
        // Quick tips and advice
        "Contamination means non-recyclables mixed in (plastic bags, food waste, greasy items) or dirty containers. Rinse items clean enough that you wouldn't be embarrassed to hand them to someone. When in doubt, check with your local recycling facility - they often have apps or websites with search functions.",
        
        "Glass jars need to be completely dry before storage to prevent mold. I run them through the dishwasher and let them air dry overnight. Label with masking tape or dry erase markers for easy changing. Store lids separately so they're easier to find.",
        
        "Best trick for food waste: Keep a 'use first' shelf in your fridge for items that need eating soon. I also started a scrap collection for making vegetable broth - carrot peels, onion ends, celery leaves. Freeze scraps until you have enough to simmer into broth!",
    ];

    public function definition(): array
    {
        return [
            'question_id' => Question::factory(),
            'user_id' => User::factory(),
            'body' => $this->faker->randomElement(self::$realAnswers),
            'is_best' => false,
            'likes_count' => $this->faker->numberBetween(0, 50),
        ];
    }

    /**
     * Indicate that this is the best answer.
     */
    public function best(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_best' => true,
        ]);
    }

    /**
     * Indicate that this answer is highly liked.
     */
    public function popular(): static
    {
        return $this->state(fn (array $attributes) => [
            'likes_count' => $this->faker->numberBetween(50, 200),
        ]);
    }

    /**
     * Create a detailed answer.
     */
    public function detailed(): static
    {
        $detailedAnswers = array_filter(self::$realAnswers, fn($a) => strlen($a) > 300);
        
        return $this->state(fn (array $attributes) => [
            'body' => $this->faker->randomElement($detailedAnswers),
        ]);
    }
}
