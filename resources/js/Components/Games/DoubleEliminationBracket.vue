<script setup lang="ts">
const routeFunc = (window as any).route || function() { return '#' }
const route = (name: string, ...params: any[]) => routeFunc(name, ...params)

interface Team {
  id: number
  name: string
}

interface MatchResult {
  score_home: number
  score_away: number
  winner_team_id: number | null
}

interface BracketMatch {
  id: number
  game_id: number
  team_home_id: number | null
  team_away_id: number | null
  round: number
  bracket: string
  match_number: number | null
  scheduled_at: string | null
  venue: string | null
  status: string
  homeTeam: Team | null
  awayTeam: Team | null
  result: MatchResult | null
}

interface MatchesByBracket {
  winners: BracketMatch[]
  losers: BracketMatch[]
  grand_final: BracketMatch[]
}

const props = defineProps<{
  matchesByBracket: MatchesByBracket
  gameId: number
}>()

const matchLabel = (matchNumber: number | null): string => {
  const labels: Record<number, string> = {
    1: 'WB Semi 1',
    2: 'WB Semi 2',
    3: 'WB Final',
    4: 'LB Round 1',
    5: 'LB Final',
    6: 'Grand Final',
    7: 'Grand Final (Reset)',
  }
  return matchNumber ? (labels[matchNumber] ?? `Match ${matchNumber}`) : 'Match'
}

const statusClass = (status: string): string => {
  switch (status) {
    case 'completed': return 'bg-green-100 text-green-800'
    case 'scheduled': return 'bg-blue-100 text-blue-800'
    default: return 'bg-gray-100 text-gray-500'
  }
}

const teamClass = (match: BracketMatch, teamId: number | null): string => {
  if (!match.result || !teamId) return ''
  if (match.result.winner_team_id === teamId) return 'font-bold text-green-700'
  if (match.result.winner_team_id && match.result.winner_team_id !== teamId) return 'text-red-500 line-through'
  return ''
}

const scoreDisplay = (match: BracketMatch): string => {
  if (!match.result) return 'vs'
  return `${match.result.score_home} – ${match.result.score_away}`
}
</script>

<template>
  <div class="space-y-8">
    <!-- Winners Bracket -->
    <div>
      <h3 class="mb-3 text-sm font-semibold uppercase tracking-wider text-blue-700">
        Winners Bracket
      </h3>
      <div class="flex flex-wrap gap-4">
        <div
          v-for="match in matchesByBracket.winners"
          :key="match.id"
          class="w-72 rounded-lg border border-blue-200 bg-blue-50 p-4 shadow-sm"
        >
          <div class="mb-2 flex items-center justify-between">
            <span class="text-xs font-semibold text-blue-600">{{ matchLabel(match.match_number) }}</span>
            <span :class="['rounded-full px-2 py-0.5 text-xs font-medium', statusClass(match.status)]">
              {{ match.status }}
            </span>
          </div>
          <div class="space-y-2">
            <div class="flex items-center justify-between gap-2">
              <span :class="['flex-1 truncate text-sm', teamClass(match, match.team_home_id)]">
                {{ match.homeTeam?.name ?? 'TBD' }}
              </span>
              <span class="text-xs font-mono font-bold text-gray-600">{{ scoreDisplay(match) }}</span>
              <span :class="['flex-1 truncate text-right text-sm', teamClass(match, match.team_away_id)]">
                {{ match.awayTeam?.name ?? 'TBD' }}
              </span>
            </div>
          </div>
          <div v-if="match.status === 'scheduled'" class="mt-3">
            <a
              :href="route('admin.matches.score', match.id)"
              class="block w-full rounded-md bg-blue-600 px-3 py-1.5 text-center text-xs font-medium text-white hover:bg-blue-700"
            >
              Enter Score
            </a>
          </div>
          <div v-else-if="match.status === 'completed'" class="mt-3">
            <a
              :href="route('admin.matches.score', match.id)"
              class="block w-full rounded-md bg-gray-200 px-3 py-1.5 text-center text-xs font-medium text-gray-700 hover:bg-gray-300"
            >
              View Score
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Losers Bracket -->
    <div v-if="matchesByBracket.losers.length > 0">
      <h3 class="mb-3 text-sm font-semibold uppercase tracking-wider text-orange-700">
        Losers Bracket
      </h3>
      <div class="flex flex-wrap gap-4">
        <div
          v-for="match in matchesByBracket.losers"
          :key="match.id"
          class="w-72 rounded-lg border border-orange-200 bg-orange-50 p-4 shadow-sm"
        >
          <div class="mb-2 flex items-center justify-between">
            <span class="text-xs font-semibold text-orange-600">{{ matchLabel(match.match_number) }}</span>
            <span :class="['rounded-full px-2 py-0.5 text-xs font-medium', statusClass(match.status)]">
              {{ match.status }}
            </span>
          </div>
          <div class="space-y-2">
            <div class="flex items-center justify-between gap-2">
              <span :class="['flex-1 truncate text-sm', teamClass(match, match.team_home_id)]">
                {{ match.homeTeam?.name ?? 'TBD' }}
              </span>
              <span class="text-xs font-mono font-bold text-gray-600">{{ scoreDisplay(match) }}</span>
              <span :class="['flex-1 truncate text-right text-sm', teamClass(match, match.team_away_id)]">
                {{ match.awayTeam?.name ?? 'TBD' }}
              </span>
            </div>
          </div>
          <div v-if="match.status === 'scheduled'" class="mt-3">
            <a
              :href="route('admin.matches.score', match.id)"
              class="block w-full rounded-md bg-orange-600 px-3 py-1.5 text-center text-xs font-medium text-white hover:bg-orange-700"
            >
              Enter Score
            </a>
          </div>
          <div v-else-if="match.status === 'completed'" class="mt-3">
            <a
              :href="route('admin.matches.score', match.id)"
              class="block w-full rounded-md bg-gray-200 px-3 py-1.5 text-center text-xs font-medium text-gray-700 hover:bg-gray-300"
            >
              View Score
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Grand Final -->
    <div v-if="matchesByBracket.grand_final.length > 0">
      <h3 class="mb-3 text-sm font-semibold uppercase tracking-wider text-purple-700">
        Grand Final
      </h3>
      <div class="flex flex-wrap gap-4">
        <div
          v-for="match in matchesByBracket.grand_final"
          :key="match.id"
          class="w-72 rounded-lg border-2 border-purple-300 bg-purple-50 p-4 shadow-md"
        >
          <div class="mb-2 flex items-center justify-between">
            <span class="text-xs font-semibold text-purple-700">{{ matchLabel(match.match_number) }}</span>
            <span :class="['rounded-full px-2 py-0.5 text-xs font-medium', statusClass(match.status)]">
              {{ match.status }}
            </span>
          </div>
          <div class="space-y-2">
            <div class="flex items-center justify-between gap-2">
              <span :class="['flex-1 truncate text-sm font-semibold', teamClass(match, match.team_home_id)]">
                {{ match.homeTeam?.name ?? 'TBD' }}
              </span>
              <span class="text-xs font-mono font-bold text-gray-700">{{ scoreDisplay(match) }}</span>
              <span :class="['flex-1 truncate text-right text-sm font-semibold', teamClass(match, match.team_away_id)]">
                {{ match.awayTeam?.name ?? 'TBD' }}
              </span>
            </div>
          </div>
          <div v-if="match.status === 'scheduled'" class="mt-3">
            <a
              :href="route('admin.matches.score', match.id)"
              class="block w-full rounded-md bg-purple-600 px-3 py-1.5 text-center text-xs font-medium text-white hover:bg-purple-700"
            >
              Enter Score
            </a>
          </div>
          <div v-else-if="match.status === 'completed'" class="mt-3">
            <a
              :href="route('admin.matches.score', match.id)"
              class="block w-full rounded-md bg-gray-200 px-3 py-1.5 text-center text-xs font-medium text-gray-700 hover:bg-gray-300"
            >
              View Score
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Placement Legend -->
    <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 text-xs text-gray-600">
      <p class="font-semibold text-gray-700">Placement Points</p>
      <div class="mt-1 flex gap-4">
        <span>🥇 1st — 10 pts</span>
        <span>🥈 2nd — 7 pts</span>
        <span>🥉 3rd — 4 pts</span>
        <span>4th — 1 pt</span>
      </div>
    </div>
  </div>
</template>
