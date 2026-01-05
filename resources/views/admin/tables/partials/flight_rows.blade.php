@forelse($flights as $flight)
                        <tr class="text-center">
                            <td>{{ $flight->flight_id }}</td>

                            {{-- Airline Name --}}
                            <td class="text-start">{{ $flight->airline->airline_id ?? $flight->airline_id}}</td>

                            {{-- Origin Airport Name --}}
                            <td class="text-start">{{ $flight->originAirport->airport_id ?? $flight->origin }}</td>

                            {{-- Destination Airport Name --}}
                            <td class="text-start">{{ $flight->destinationAirport->airport_id ?? $flight->destination }}</td>

                            {{-- Formatted Dates --}}
                            <td class="text-start">{{ $flight->departure_time->format('d M Y, H:i') }}</td>
                            <td class="text-start">{{ $flight->arrival_time->format('d M Y, H:i') }}</td>

                            <td class="text-start">{{ $flight->seats_economy }}</td>
                            <td class="text-start">{{ $flight->seats_business }}</td>
                            <td class="text-start">{{ $flight->available_economy }}</td>
                            <td class="text-start">{{ $flight->available_business }}</td>

                            <td class="text-start">₹{{ number_format($flight->price_economy, 2) }}</td>
                            <td class="text-start">₹{{ number_format($flight->price_business, 2) }}</td>
                            {{-- Dynamic Status Badge --}}
                            <td>
                                @php
                                    $status = $flight->current_status;
                                    $badgeClass = match($status) {
                                        'Pending' => 'bg-secondary',
                                        'Running' => 'bg-primary',
                                        'Landed' => 'bg-success',
                                        'Cancelled' => 'bg-danger',
                                        'Delayed' => 'bg-warning text-dark',
                                        default => 'bg-dark'
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $status }}</span>
                            </td>

                            {{-- Action Buttons --}}
                            <td>
                                {{-- Delay Button --}}
                                @if($flight->current_status === 'Cancelled' || $flight->current_status === 'Landed' )
                                    <button class="btn btn-sm btn-warning" disabled>
                                        <i class="fas fa-clock"></i> Delay
                                    </button>
                                @else
                                   <button class="btn btn-warning btn-sm delay-btn mb-1" data-id="{{ $flight->flight_id }}">Delay</button> 
                                @endif
                                {{-- Cancel Button --}}
                                @if($flight->current_status === 'Cancelled')
                                    <button class="btn btn-sm btn-danger" disabled>
                                        <i class="fas fa-ban"></i> Cancel
                                    </button>
                                @elseif(now()->lt($flight->departure_time))
                                    <button class="btn btn-danger btn-sm cancel-btn" data-id="{{ $flight->flight_id }}">Cancel</button>
                                @else
                                    <button class="btn btn-sm btn-danger" disabled>
                                        <i class="fas fa-ban"></i> Cancel 
                                    </button>
                                @endif 
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="14" class="text-center text-muted py-4">No flights found.</td>
                        </tr>
                    @endforelse
                   



