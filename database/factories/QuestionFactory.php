<?php

namespace Database\Factories;

use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionFactory extends Factory
{
    protected $model = Question::class;

    private static $realQuestions = [
        // Recycling Questions
        ['category' => 'Recycling', 'tags' => ['recycling', 'plastic'], 'title' => 'What types of plastic can actually be recycled?', 'body' => "I'm confused about plastic recycling numbers. I see different numbers on plastic containers (1-7), but I'm not sure which ones my local recycling facility accepts. Can someone explain what each number means and which plastics are actually recyclable in most communities?"],
        ['category' => 'Recycling', 'tags' => ['recycling', 'electronics'], 'title' => 'Where can I recycle old electronics safely?', 'body' => "I have several old phones, a broken laptop, and an old TV that I need to dispose of. I know these shouldn't go in regular trash due to hazardous materials. What are the best options for e-waste recycling? Are there any programs that accept these items?"],
        ['category' => 'Recycling', 'tags' => ['recycling', 'glass'], 'title' => 'Is it worth recycling broken glass items?', 'body' => "I accidentally broke a glass vase and I'm wondering if broken glass can be recycled. Should I put it in my recycling bin or does it need special handling? Also, what about mirrors and window glass - are these recyclable too?"],
        ['category' => 'Recycling', 'tags' => ['recycling', 'paper'], 'title' => 'Can I recycle pizza boxes with grease stains?', 'body' => "I've heard conflicting information about recycling pizza boxes. Some say grease contamination makes them non-recyclable, others say it's fine. What's the correct answer? What about other food-contaminated cardboard?"],
        
        // Upcycling Questions
        ['category' => 'Product Upcycling', 'tags' => ['upcycling', 'diy'], 'title' => 'Creative ideas for upcycling old wooden pallets?', 'body' => "I have access to several old wooden pallets from a shipping company. I've seen people make furniture and planters from them. What are some creative and practical upcycling projects I can do with pallets? Any tips for safely disassembling and preparing them?"],
        ['category' => 'Product Upcycling', 'tags' => ['upcycling', 'clothing'], 'title' => 'How to upcycle old jeans into something useful?', 'body' => "I have a pile of old jeans that don't fit anymore but are still in decent condition. Instead of throwing them away, I'd like to upcycle them. What are some practical projects I can make from old denim? I'm a beginner at sewing but willing to learn!"],
        ['category' => 'Product Upcycling', 'tags' => ['upcycling', 'furniture'], 'title' => 'Best way to refinish old wooden furniture?', 'body' => "I found some vintage wooden chairs at a thrift store that are structurally sound but look worn out. What's the best process for refinishing them? Should I sand, paint, or stain? What products do you recommend for beginners?"],
        ['category' => 'Product Upcycling', 'tags' => ['upcycling', 'glass'], 'title' => 'Upcycling wine bottles - safe cutting techniques?', 'body' => "I want to turn wine bottles into drinking glasses and planters. What's the safest way to cut glass bottles at home? Do I need special tools? Are there any techniques you'd recommend for smooth edges?"],
        
        // Composting Questions
        ['category' => 'Waste Management', 'tags' => ['composting', 'organic'], 'title' => 'Starting a compost bin for beginners - where to start?', 'body' => "I want to start composting my kitchen scraps to reduce waste and create fertilizer for my garden. What type of compost bin should I get? What can and can't go in it? How do I maintain it to avoid smells and pests?"],
        ['category' => 'Waste Management', 'tags' => ['composting', 'organic'], 'title' => 'Can I compost citrus peels and onions?', 'body' => "I've read conflicting advice about composting citrus fruits and onions. Some sources say they're too acidic or take too long to break down. Others say they're fine. What's your experience with composting these items?"],
        ['category' => 'Waste Management', 'tags' => ['composting', 'apartment'], 'title' => 'Composting in a small apartment - is it possible?', 'body' => "I live in a small apartment without outdoor space. Is there a way to compost kitchen waste indoors without creating odors or attracting pests? I've heard about bokashi and worm composting - are these good options?"],
        
        // Zero Waste Questions
        ['category' => 'Zero Waste', 'tags' => ['zero-waste', 'lifestyle'], 'title' => 'Tips for reducing single-use plastics in daily life?', 'body' => "I'm trying to reduce my plastic consumption but finding it challenging. What are practical swaps I can make in my daily routine? I'm particularly struggling with food packaging and takeout containers. Any suggestions?"],
        ['category' => 'Zero Waste', 'tags' => ['zero-waste', 'shopping'], 'title' => 'Best reusable alternatives to common disposable items?', 'body' => "I want to transition to reusable products but there are so many options. What are the most durable and practical alternatives to plastic bags, water bottles, food wraps, and straws? Which brands or types do you recommend?"],
        ['category' => 'Zero Waste', 'tags' => ['zero-waste', 'kitchen'], 'title' => 'How to store food without plastic containers?', 'body' => "I'm trying to eliminate plastic from my kitchen. What are good alternatives for food storage? Glass containers, beeswax wraps, silicone bags? What has worked best for you in terms of durability and practicality?"],
        
        // Sustainability Questions
        ['category' => 'Sustainability', 'tags' => ['sustainability', 'tips'], 'title' => 'What has the biggest impact: recycling, composting, or reducing consumption?', 'body' => "I'm trying to be more environmentally conscious but feel overwhelmed. If I had to prioritize one action, what would have the biggest positive impact? Should I focus on recycling more, starting composting, or simply buying less stuff?"],
        ['category' => 'Sustainability', 'tags' => ['sustainability', 'energy'], 'title' => 'Energy-efficient ways to reduce household waste?', 'body' => "Besides recycling and composting, what other ways can I reduce my household's environmental impact? I'm interested in energy efficiency, water conservation, and waste reduction strategies. What changes have you made that really made a difference?"],
        ['category' => 'Sustainability', 'tags' => ['sustainability', 'community'], 'title' => 'How to encourage neighbors to recycle properly?', 'body' => "I notice many people in my apartment complex aren't recycling correctly or at all. Contaminated recycling bins are becoming an issue. How can I help educate my neighbors about proper recycling without seeming preachy? Any community program ideas?"],
        
        // DIY Projects
        ['category' => 'DIY Projects', 'tags' => ['diy', 'creative'], 'title' => 'DIY cleaning products from household items?', 'body' => "I want to make my own cleaning products to reduce plastic bottle waste and avoid harsh chemicals. What are effective recipes using common household ingredients like vinegar, baking soda, and lemon? Which ones actually work well?"],
        ['category' => 'DIY Projects', 'tags' => ['diy', 'garden'], 'title' => 'Building a rain barrel for garden irrigation?', 'body' => "I'd like to collect rainwater for watering my garden. Has anyone built their own rain barrel? What materials do I need? Are there any legal restrictions I should know about? How do you prevent mosquitos?"],
        ['category' => 'DIY Projects', 'tags' => ['diy', 'reuse'], 'title' => 'Creative ways to reuse glass jars?', 'body' => "I save all my glass jars but I'm running out of storage ideas. Besides using them for food storage, what are creative ways to reuse glass jars? Looking for both practical and decorative ideas!"],
        
        // E-waste Questions
        ['category' => 'Recycling', 'tags' => ['electronics', 'e-waste'], 'title' => 'What to do with old phone chargers and cables?', 'body' => "I have a drawer full of old phone chargers, USB cables, and adapters that I don't use anymore. Can these be recycled? Is there any value in the materials? Should I take them somewhere special or just throw them away?"],
        ['category' => 'Recycling', 'tags' => ['electronics', 'e-waste'], 'title' => 'Safely disposing of batteries - what are my options?', 'body' => "I've been collecting old batteries (AA, AAA, phone batteries, etc.) because I know they shouldn't go in regular trash. Where can I safely dispose of them? Are there drop-off locations or mail-in programs?"],
        
        // General Questions
        ['category' => 'General', 'tags' => ['waste-management', 'community'], 'title' => 'Why is recycling contamination such a big problem?', 'body' => "I've been reading about how contaminated recycling often ends up in landfills anyway. What exactly constitutes contamination? How clean do items need to be? Is it better to throw something away if you're not sure it's clean enough to recycle?"],
        ['category' => 'General', 'tags' => ['recycling', 'education'], 'title' => 'Teaching kids about recycling and waste reduction?', 'body' => "I want to teach my children about environmental responsibility and proper recycling. What are age-appropriate ways to involve kids in waste reduction? Any fun activities or resources you'd recommend?"],
        ['category' => 'General', 'tags' => ['sustainability', 'shopping'], 'title' => 'Is buying second-hand really better for the environment?', 'body' => "I've started shopping at thrift stores and buying used items online. I feel good about it, but is it actually making a difference? What's the environmental impact of second-hand shopping versus buying new sustainable products?"],
        ['category' => 'Environmental Tips', 'tags' => ['tips', 'lifestyle'], 'title' => 'Simple daily habits to reduce waste?', 'body' => "I'm new to environmental consciousness and want to start with easy changes. What are simple daily habits I can adopt to reduce waste? I don't want to overhaul my life immediately, just start with practical first steps."],
        ['category' => 'Environmental Tips', 'tags' => ['tips', 'food-waste'], 'title' => 'How to reduce food waste in the kitchen?', 'body' => "I feel guilty about how much food I throw away. What strategies do you use to minimize food waste? Tips for meal planning, storage, or using leftovers creatively? Also, what food scraps can be regrown?"],
    ];

    public function definition(): array
    {
        $question = $this->faker->randomElement(self::$realQuestions);

        return [
            'user_id' => User::factory(),
            'title' => $question['title'],
            'body' => $question['body'],
            'category' => $question['category'],
            'tags' => $question['tags'],
            'views_count' => $this->faker->numberBetween(0, 500),
            'answers_count' => 0, // Will be updated when answers are created
            'is_resolved' => false,
            'best_answer_id' => null,
        ];
    }

    /**
     * Indicate that the question is resolved.
     */
    public function resolved(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_resolved' => true,
        ]);
    }

    /**
     * Indicate that the question has many views.
     */
    public function popular(): static
    {
        return $this->state(fn (array $attributes) => [
            'views_count' => $this->faker->numberBetween(500, 2000),
        ]);
    }

    /**
     * Indicate that the question is about recycling.
     */
    public function recycling(): static
    {
        $recyclingQuestions = array_filter(self::$realQuestions, fn($q) => $q['category'] === 'Recycling');
        $question = $this->faker->randomElement($recyclingQuestions);
        
        return $this->state(fn (array $attributes) => [
            'category' => $question['category'],
            'tags' => $question['tags'],
            'title' => $question['title'],
            'body' => $question['body'],
        ]);
    }

    /**
     * Indicate that the question is about upcycling.
     */
    public function upcycling(): static
    {
        $upcyclingQuestions = array_filter(self::$realQuestions, fn($q) => $q['category'] === 'Product Upcycling');
        $question = $this->faker->randomElement($upcyclingQuestions);
        
        return $this->state(fn (array $attributes) => [
            'category' => $question['category'],
            'tags' => $question['tags'],
            'title' => $question['title'],
            'body' => $question['body'],
        ]);
    }
}
