@extends('page')

@section('title', 'Our Founders')
@section('description', 'Meet Chhorn Sambo, Tes Vireak, and Mao Chanthou, the people behind Reading for the Future and its commitment to education in rural Cambodia.')
@section('intro', 'Meet the People Behind Reading for the Future')

@section('page-content')
    <nav class="jump" aria-label="On this page">
        <div class="wrap">
            <a href="#chhorn-sambo">Chhorn Sambo</a>
            <a href="#tes-vireak">Tes Vireak</a>
            <a href="#mao-chanthou">Mao Chanthou</a>
            <a href="#shared-story">Our Shared Story</a>
            <a href="#shared-commitment">Our Shared Commitment</a>
        </div>
    </nav>

    <section class="section" id="chhorn-sambo" aria-labelledby="chhorn-sambo-title">
        <div class="wrap founder-profile" id="doung-sopheak">
            <div class="founder-portrait">
                <img src="{{ asset('foundation/founders/doung-sopheak.png') }}?v={{ filemtime(public_path('foundation/founders/doung-sopheak.png')) }}"
                     alt="Chhorn Sambo" width="948" height="1138" loading="eager" decoding="async">
                <blockquote class="founder-belief">
                    <p>“Every child deserves access to knowledge, regardless of where they are born or how much their family earns.”</p>
                    <cite>Chhorn Sambo · Personal belief</cite>
                </blockquote>
            </div>
            <div class="prose founder-biography">
                <h2 id="chhorn-sambo-title">Chhorn Sambo</h2>
                <p class="lead">Building a Better Future Through Education</p>
                <dl class="facts founder-facts">
                    <div><dt>Age</dt><dd>39 years old</dd></div>
                    <div><dt>Hometown</dt><dd>A rural village in Kampong Thom Province, Cambodia</dd></div>
                    <div><dt>Proposed role</dt><dd>Community Development and Strategic Planning</dd></div>
                </dl>
                <p>Chhorn Sambo was born and raised in a small rural village in Cambodia, where his family depended primarily on agriculture. Growing up in a family with limited financial resources, he experienced many challenges in accessing quality education, books, and learning materials.</p>
                <p>From a young age, Chhorn Sambo developed a strong passion for reading. Although his family could rarely afford to buy books, he always looked for opportunities to read whenever possible. He believed that reading was the foundation of knowledge and that knowledge could help people overcome poverty, discover opportunities, and improve their lives.</p>
                <p>As he grew older, Chhorn Sambo recognized that many children in rural communities continued to experience the same difficulties he had faced during his childhood. Many students lacked textbooks, notebooks, and other basic educational materials, while some had very limited access to libraries.</p>
                <p>These experiences inspired him to work together with Tes Vireak and Mao Chanthou to develop Reading for the Future, an organization dedicated to improving educational opportunities for children in rural Cambodia.</p>
                <p>Through the organization, Chhorn Sambo hopes to establish a welcoming village library, encourage community participation, and build relationships with individuals and organizations that share the same vision for education.</p>
                <p>His greatest ambition is to ensure that children growing up in rural villages have better educational opportunities than he had during his childhood.</p>
            </div>
        </div>
    </section>

    <section class="section tint" id="tes-vireak" aria-labelledby="tes-vireak-title">
        <div class="wrap founder-profile">
            <div class="founder-portrait">
                <img src="{{ asset('foundation/founders/tes-vireak.png') }}" alt="Tes Vireak" width="1122" height="1402" loading="lazy" decoding="async">
                <blockquote class="founder-belief">
                    <p>“When we give a child a book, we give them an opportunity to imagine, learn, and build a better future.”</p>
                    <cite>Tes Vireak · Personal belief</cite>
                </blockquote>
            </div>
            <div class="prose founder-biography">
                <h2 id="tes-vireak-title">Tes Vireak</h2>
                <p class="lead">Inspiring Children Through Reading and Education</p>
                <dl class="facts founder-facts">
                    <div><dt>Age</dt><dd>38 years old</dd></div>
                    <div><dt>Hometown</dt><dd>A rural village in Prey Veng Province, Cambodia</dd></div>
                    <div><dt>Proposed role</dt><dd>Education and Community Engagement</dd></div>
                </dl>
                <p>Tes Vireak grew up in a modest farming family in rural Cambodia, balancing education with household responsibilities and agricultural activities.</p>
                <p>Despite the challenges of rural life, Tes Vireak remained passionate about education. From an early age, Tes Vireak believed that reading books was one of the most powerful ways to gain knowledge, develop confidence, and understand the world beyond the village.</p>
                <p>Because books were difficult to obtain, Tes Vireak often borrowed reading materials from teachers and friends. Every book introduced new ideas, strengthened imagination, and encouraged the pursuit of a better future.</p>
                <p>As an adult, Tes Vireak became increasingly concerned about children from disadvantaged families, especially those whose parents struggle to provide essential educational materials.</p>
                <p>These childhood experiences motivated Tes Vireak to join Chhorn Sambo and Mao Chanthou in developing Reading for the Future. Tes Vireak believes that encouraging children to read from a young age can help them develop curiosity, creativity, communication skills, and a lifelong passion for learning.</p>
                <p>Through the organization, Tes Vireak hopes to organize reading activities, encourage parents to support their children&#x27;s education, and work closely with teachers to identify students who need additional assistance.</p>
                <p>Tes Vireak is particularly passionate about ensuring that both boys and girls have equal access to books, learning materials, and educational opportunities.</p>
            </div>
        </div>
    </section>

    <section class="section" id="mao-chanthou" aria-labelledby="mao-chanthou-title">
        <div class="wrap founder-profile">
            <div class="founder-portrait">
                <img src="{{ asset('foundation/founders/mao-chanthou.png') }}" alt="Mao Chanthou" width="1086" height="1448" loading="lazy" decoding="async">
                <blockquote class="founder-belief">
                    <p>“Knowledge should never be limited by geography, poverty, or circumstances. Every child deserves the opportunity to learn.”</p>
                    <cite>Mao Chanthou · Personal belief</cite>
                </blockquote>
            </div>
            <div class="prose founder-biography">
                <h2 id="mao-chanthou-title">Mao Chanthou</h2>
                <p class="lead">Connecting Knowledge with Future Opportunities</p>
                <dl class="facts founder-facts">
                    <div><dt>Age</dt><dd>36 years old</dd></div>
                    <div><dt>Hometown</dt><dd>A rural village in Kampong Cham Province, Cambodia</dd></div>
                    <div><dt>Proposed role</dt><dd>Operations, Technology and Resource Development</dd></div>
                </dl>
                <p>Mao Chanthou was born and raised in a rural Cambodian village where access to libraries, technology, and educational resources was limited. His family worked hard to support his education, but purchasing additional books and study materials was often financially challenging.</p>
                <p>Since childhood, Mao Chanthou has been curious about how things work and how knowledge can improve people&#x27;s lives. He enjoyed reading textbooks, newspapers, and educational books whenever they were available.</p>
                <p>He strongly believed that reading from a young age could strengthen critical thinking, expand knowledge, and help individuals discover opportunities beyond their immediate surroundings.</p>
                <p>As he grew older, Mao Chanthou developed a particular interest in technology, innovation, and community development. He recognized that children in rural villages often face a significant gap in access to information and educational resources compared with children living in urban areas.</p>
                <p>With a desire to help reduce this gap, Mao Chanthou joined Chhorn Sambo and Tes Vireak in developing Reading for the Future.</p>
                <p>Through the organization, he hopes to support the collection and distribution of books, develop effective systems for managing library resources, coordinate educational donations, and explore opportunities to introduce digital learning resources in rural communities.</p>
                <p>His long-term ambition is to help create a sustainable learning environment where children can access both traditional books and modern educational resources.</p>
            </div>
        </div>
    </section>

    <section class="section wrap rule-top split" id="shared-story" aria-labelledby="shared-story-title">
        <h2 id="shared-story-title">Our Shared Story</h2>
        <div class="prose">
            <p>Chhorn Sambo, Tes Vireak, and Mao Chanthou come from different rural villages in Cambodia, but they share similar childhood experiences, challenges, and dreams.</p>
            <p>Having grown up in communities with limited access to books and educational resources, they understand how difficult it can be for children from disadvantaged families to pursue their education.</p>
            <p>From a young age, all three believed that reading books was essential to gaining knowledge, developing personal abilities, and creating better opportunities in life.</p>
            <p>Their shared experiences and commitment to education brought them together with a common purpose: to develop Reading for the Future (<span lang="km">អង្គការអានដើម្បីអនាគត</span>).</p>
            <p>They are working to build an organization that encourages children to develop reading habits from an early age and provides practical educational support to rural communities.</p>
        </div>
    </section>

    <section class="section tint" id="shared-commitment" aria-labelledby="shared-commitment-title">
        <div class="wrap split">
            <h2 id="shared-commitment-title">Our Shared Commitment</h2>
            <ul class="steps">
                <li>Establish village libraries where children can freely read and borrow books.</li>
                <li>Provide reading books and textbooks to rural primary schools.</li>
                <li>Support children from disadvantaged families with notebooks, pencils, school supplies, and other essential study materials.</li>
                <li>Encourage children to develop a love of reading from an early age.</li>
                <li>Promote equal access to education for all children.</li>
                <li>Work with teachers, parents, volunteers, donors, and community members.</li>
                <li>Build sustainable educational programmes that benefit future generations.</li>
            </ul>
        </div>
    </section>

    @include('partials.donation')
@endsection
