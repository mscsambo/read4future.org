<dl class="contact-details">
    @if (config('foundation.contact_email'))
        <div>
            <dt>Email</dt>
            <dd><a href="mailto:{{ config('foundation.contact_email') }}">{{ config('foundation.contact_email') }}</a></dd>
        </div>
    @endif
    <div>
        <dt>Phone</dt>
        <dd><a href="tel:+85511949556">011949556</a></dd>
    </div>
    <div>
        <dt>Main office</dt>
        <dd>
            <address>
                #354, Street 1984, Phum Krong Thmei, Sangkat Kouk Khleang<br>
                Khan Saensokh, Phnom Penh Capital 120806
            </address>
        </dd>
    </div>
</dl>
