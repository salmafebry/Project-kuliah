@props(['url'])
<tr>
    <td class="header">
        <a href="{{ $url }}"
            style="display: inline-block; color: #0d6efd; font-family: 'Poppins', sans-serif; font-size: 24px; font-weight: 700; text-decoration: none;">
            {{ $slot }}
        </a>
    </td>
</tr>
